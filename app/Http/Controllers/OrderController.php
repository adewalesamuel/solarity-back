<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Order;
use App\Http\Auth;
use App\Http\Requests\OrderPaymentRequest;
use App\Http\Requests\OrderProductRequest;
use App\Http\Requests\OrderStatusChangeRequest;
use App\Http\Requests\StoreOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\Jobs\AdminMailNotificationJob;
use App\Jobs\MailNotificationJob;
use App\Models\Cart;
use App\Models\Estimate;
use App\Models\Product;
use App\Models\PromoCode;
use App\Models\User;
use App\Notifications\AdminPaymentSuccessNotification;
use App\Notifications\ContractSigninNotification;
use App\Notifications\NewOrderNotifcation;
use App\Notifications\OrderCanceledNotification;
use App\Notifications\OrderInDeliveryNotification;
use App\Notifications\PaymentSuccessNotification;
use App\Repository\ContractRepostory;
use App\Repository\InvoiceRepository;
use App\Solarity\OrderStatusType;
use App\Solarity\OrderType;
use App\Solarity\PeriodType;
use App\Solarity\Solarity;
use App\Stripe\Payment;
use App\Stripe\Stripe;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Stripe\Event;
use Stripe\Webhook;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$orders = Order::with(['user', 'product', 'products'])
        ->orderBy('created_at', 'desc');
        $user = $request->input('user');
        $type = $request->input('type');

        if (isset($type)) $orders = $orders->where('type', $type);

        if (isset($user)) {
            $orders = $orders->where('user_id',
            User::where('name', 'like', "%$user%")
            ->orWhere('email', 'like', "%$user%")->first()?->id);
        }

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $orders = $orders->get();
        } else {
            $orders = $orders->paginate();
        }

        $data = [
            'success' => true,
            'orders' => $orders
        ];

        return response()->json($data);
    }

    public function user_index(Request $request)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
    	$orders = Order::where('user_id', $auth_user->id)
        ->with(['user', 'product', 'products'])->orderBy('created_at', 'desc');

        if ($request->input('type'))
            $orders = $orders->where('type', $request->input('type'));

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $orders = $orders->get();
        } else {
            $orders = $orders->paginate();
        }

        $orders->each(function ($order) {
            $start_date = Carbon::parse($order->created_at);
            $end_date = Carbon::parse($order->end_subscription_date);
            $remainingMonths = $start_date->diffInMonths($end_date);

            $order->setAttribute('remaining_months', intval($remainingMonths));
        });

        $data = [
            'success' => true,
            'orders' => $orders
        ];

        return response()->json($data);
    }

    public function user_subscription_show(Request $request) {
        $auth_user = Auth::getUser($request, Auth::USER);
        $solarity_assure = Product::where('slug', Solarity::SOLARITY_ASSURE_SLUG)->first();
        $subscription = Order::where('type', OrderType::SUBSCRIPTION)
        ->where('user_id', $auth_user->id)
        ->where('product_id', '!=', $solarity_assure?->id)
        ->with(['user', 'product'])
        ->latest()->first();

        $data = [
            'success' => true,
            'subscription' => $subscription
        ];

        return response()->json($data, 200);
    }

    public function invoice(Request $request, Order $order) {
        $data = [
            'success' => true,
            'invoice' => $order->invoice()
            ->with(['order', 'order.product', 'order.user'])->first()
        ];

        return response()->json($data, 200);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(StoreOrderRequest $request)
    {
        $validated = $request->validated();

        $order = new Order;

        $order->product_id = $validated['product_id'] ?? null;
		$order->user_id = $validated['user_id'] ?? null;
		$order->amount = $validated['amount'] ?? null;
		$order->status = $validated['status'] ?? 'pending';
		$order->type = $validated['type'] ?? 'sale';
        $order->quantity = $validated['quantity'] ?? 1;
        $order->end_subscription_date = $validated['end_subscription_date'] ?? null;

        $order->save();

        $data = [
            'success'       => true,
            'order'   => $order
        ];

        return response()->json($data);
    }

    public function cart_store(StoreOrderRequest $request)
    {
        $validated = $request->validated();

        DB::beginTransaction();

        try {
            if (!isset($validated['user_id']))
                throw new \Exception("veuillez spécifier un utilisateur");

            $order = new Order;

            $order->quantity = $validated['quantity'] ?? 1;
            $order->type = $validated['type'] ?? OrderType::SALE;
            $order->status = $validated['status'] ?? 'pending';
            $order->user_id = $validated['user_id'];

            if (isset($validated['promo_code']))
                $order->applyPromoCode(PromoCode::where('code', $validated['promo_code']));

            $order->amount = number_format($order->amount, 2, '.', '');

            $order->save();

            $cart = Cart::where('user_id', $validated['user_id']);
            $amount = $cart->sum('amount');
            $product_id_list = $cart->get()->pluck('product_id')->toArray();

            if (count($product_id_list) < 1) abort(404, 'produits non trouvé');

            $order->amount = number_format($amount, 2, '.', '');

            $order->products()->sync($product_id_list);
            $order->save();

            $cart->forceDelete();

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            abort(400, $th->getMessage());
        }

        MailNotificationJob::dispatchAfterResponse(
            Auth::getUser($request, Auth::USER),
            new NewOrderNotifcation($order));

        $data = [
            'success'       => true,
            'order'   => $order
        ];

        return response()->json($data);
    }

    public function estimate_store(StoreOrderRequest $request)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
        $validated = $request->validated();

        DB::beginTransaction();

        try {
            $order = new Order;

            $order->quantity = $validated['quantity'] ?? 1;
            $order->type = $validated['type'] ?? OrderType::SALE;
            $order->status = $validated['status'] ?? 'pending';
            $order->user_id = $auth_user->id;

            if (isset($validated['promo_code']))
                $order->applyPromoCode(PromoCode::where('code', $validated['promo_code']));

            $order->amount = number_format($order->amount, 2, '.', '');

            $order->save();

            $estimate = Estimate::findOrFail($validated['estimate_id']);
            $amount = $estimate->sum('amount');
            $product_id_list = $estimate->get()->pluck('product_id')->toArray();

            if (count($product_id_list) < 1) abort(404, 'produits non trouvé');

            $order->amount = number_format($amount, 2, '.', '');

            $order->products()->sync($product_id_list);
            $order->save();

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            abort(400, $th->getMessage());
        }

        MailNotificationJob::dispatchAfterResponse(
            Auth::getUser($request, Auth::USER),
            new NewOrderNotifcation($order));

        $data = [
            'success'       => true,
            'order'   => $order
        ];

        return response()->json($data);
    }

    public function user_store_v2(StoreOrderRequest $request)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
        $validated = $request->validated();

        DB::beginTransaction();

        try {
            $order = new Order;
            $product = Product::find($validated['product_id'] ?? null);

            $order->quantity = $validated['quantity'] ?? 1;
            $order->type = $validated['type'] ?? OrderType::SALE;
            $order->status = $validated['status'] ?? 'pending';

            $order->product_id = $product?->id;
            $order->user_id = $auth_user->id;

            $period_type = $validated['period_type'] ?? PeriodType::PRIMARY;

            $order->setQuantifiedAmount($product?->primary_price);

            if ($order->type == OrderType::SUBSCRIPTION)
                $order->setSubscriptionAmountAndDate($period_type, $product);

            if (isset($product?->first_deposit_amount))
                $order->addFirstDepositAmount($product);

            if (isset($validated['promo_code']))
                $order->applyPromoCode(PromoCode::where('code', $validated['promo_code']));

            $order->amount = number_format($order->amount, 2, '.', '');

            $order->save();

            if (!$product) {
                $cart = Cart::where('user_id', $auth_user?->id)
                ->orWhere('ip_address', $request->ip());
                $amount = $cart->sum('amount');
                $product_id_list = $cart->get()->pluck('product_id')->toArray();

                if (count($product_id_list) < 1) abort(404, 'produits non trouvé');

                $order->amount = number_format($amount, 2, '.', '');

                $order->products()->sync($product_id_list);
                $order->save();

                $cart->forceDelete();
            }

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();

            report($th);
            abort(400, $th->getMessage());
        }

        MailNotificationJob::dispatchAfterResponse(
            Auth::getUser($request, Auth::USER),
            new NewOrderNotifcation($order));

        $data = [
            'success'       => true,
            'order'   => $order
        ];

        return response()->json($data);
    }

    public function user_store(StoreOrderRequest $request)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
        $validated = $request->validated();

        $product = Product::findOrFail($validated['product_id']);
        $order = new Order;

        $quantity = $validated['quantity'] ?? 1;
        $type = $validated['type'] ?? OrderType::SALE;
        $period_type = $validated['period_type'] ?? PeriodType::PRIMARY;
        $amount = $product->primary_price * $quantity;
        $end_subscription_date = $validated['end_subscription_date'] ?? null;

        if (isset($product->first_deposit_amount))
            $amount += $product->first_deposit_amount;

        if ($type == OrderType::SUBSCRIPTION) {
            switch ($period_type) {
                case PeriodType::FULL:
                    $amount = $product->full_price * $quantity;

                    break;
                case PeriodType::OTHER;
                    $amount = ($product->first_deposit_amount * $quantity) + $product->other_price;
                    $end_subscription_date = Carbon::today()->addMonth($product->other_period);

                    break;
                case PeriodType::PRIMARY:
                    $amount = $product->primary_price + ($product->first_deposit_amount * $quantity);
                    $end_subscription_date = Carbon::today()->addMonth($product->primary_period);

                    break;
                default:
                    $amount = $product->primary_price * $quantity;
                    break;
            }
        }

        $order->product_id = $product->id;
		$order->amount = number_format($amount, 2, '.', '');
		$order->status = $validated['status'] ?? 'pending';
		$order->type = $type;
        $order->quantity = $quantity;
        $order->end_subscription_date = $end_subscription_date;

        $order->user_id = $auth_user->id;

        $order->save();

        MailNotificationJob::dispatchAfterResponse(
            Auth::getUser($request, Auth::USER),
            new NewOrderNotifcation($order));

        $data = [
            'success'       => true,
            'order'   => $order
        ];

        return response()->json($data);
    }

    public function product_store(OrderProductRequest $request) {
        $validated = $request->validated();

        $order = Order::findOrFail($validated['order_id']);
        $product = Product::findOrFail($validated['product_id']);

        $order->products()->attach($product->id);

        $data = [
            'product' => $product,
            'order' => $order
        ];

        return response()->json($data, 200);
    }

    public function payment_method(Request $request) {
        $auth_user = $request->user();

        if (!$auth_user->hasStripeId()) $auth_user->createAsStripeCustomer();

        $data = [
            'success' => true,
            'intent' => $auth_user->createSetupIntent()
        ];

        return response()->json($data, 200);
    }

    public function payment(OrderPaymentRequest $request, Order $order) {
        $request->validated();
        $auth_user = Auth::getUser($request, Auth::USER);
        $payment_response = new Payment(true, '');
        $product_slug = '';

        if ($order->product && $order->product->slug === Solarity::SOLARITY_PLUS_SLUG)
            $product_slug = Solarity::getSolairtyPlusSlugByOrder($order->quantity);

        $price_id = config('app.env') == 'local' ?
        Solarity::STRIPE_TEST_SUBSCRIPTION_PRICE_ID :
        Solarity::getPriceId($product_slug);

        DB::beginTransaction();

        try {
            if ($order->type == OrderType::SUBSCRIPTION) {
                $payment_response = Stripe::makeSubscription(
                    $request,
                    $order->Id,
                    Solarity::STRIPE_SUBSCRIPTION_NAME,
                    $price_id
                );

                if ($payment_response->requires_action === false &&
                $order->product->first_deposit_amount &&
                $order->product->first_deposit_amount > 1) {
                    Stripe::makePayment(
                        $request,
                        $order->product->first_deposit_amount,
                        $order->id
                    );
                }
            } else {
                $payment_response = Stripe::makePayment(
                    $request,
                    $order->amount,
                    $order->id
                );
            }

            if ($payment_response->requires_action === true) {
                $data = [
                    'redirect_url' => route(
                        'cashier.payment',
                        [
                            $payment_response->id,
                            'redirect' => config('app.front_url') . '/abonnements'
                        ],
                    )
                ];

                return response()->json($data, 200);
            }

            $order->status = 'validated';
            $order->save();

            InvoiceRepository::store([
                'number' => Str::random(10),
                'subject' => '',
                'date' => $order->created_at,
                'footer' => '',
                'order_id' => $order->id
            ]);

            if ($order->type == OrderType::SUBSCRIPTION) {
                $contract = ContractRepostory::makeContractByOrder($auth_user, $order);

                MailNotificationJob::dispatchAfterResponse(
                    $auth_user,
                    new ContractSigninNotification($contract)
                );
            }

            MailNotificationJob::dispatchAfterResponse(
                $auth_user,
                new PaymentSuccessNotification($order));
            AdminMailNotificationJob::dispatchAfterResponse(
                new AdminPaymentSuccessNotification($order));

            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            abort(400, $th->getMessage());
        }

        $data = [
            'success' => true,
            'order' => $order
        ];

        return response()->json($data, 200);
    }

    public function stripe_webhooks(Request $request) {
        DB::beginTransaction();

        try {
            if (config('app.env') == 'production') {
                $event = Webhook::constructEvent(
                    $request->getContent(),
                    $request->header('Stripe-Signature'),
                    config('cashier.webhook.secret')
                );
            } else {
                $event = Event::constructFrom($request->all());
            }

            $order = Order::findOrFail($event->data->object->metadata['order_id'] ?? '');

            if ($order->status == OrderStatusType::VALIDATED)
                return response()->json(null, 200);

            $auth_user = $order->user;

            switch ($event->type) {
                case Event::INVOICE_PAYMENT_SUCCEEDED:
                    $order->status =  OrderStatusType::VALIDATED;

                    InvoiceRepository::store([
                        'number' => Str::random(10),
                        'subject' => '',
                        'date' => $order->created_at,
                        'footer' => '',
                        'order_id' => $order->id
                    ]);

                    if ($order->type == OrderType::SUBSCRIPTION) {
                        $order->removeFirstDepositAmount($order->product);
                        $order->amount = number_format($order->amount, 2, '.', '');

                        $contract = ContractRepostory::makeContractByOrder($auth_user, $order);

                        MailNotificationJob::dispatchAfterResponse(
                            $auth_user,
                            new ContractSigninNotification($contract)
                        );
                    }

                    MailNotificationJob::dispatchAfterResponse(
                        $auth_user,
                        new PaymentSuccessNotification($order));
                    AdminMailNotificationJob::dispatchAfterResponse(
                        new AdminPaymentSuccessNotification($order));

                    break;
                case Event::INVOICE_PAYMENT_FAILED:
                    $order->status =  OrderStatusType::REJECTED;
                    break;
            }

            $order->save();
            DB::commit();
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error($th);

            abort(400, $th->getMessage());
        }

        return response()->json(null, 200);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function show(Order $order)
    {
        $order->user;
        $order->product;
        $order->products;

        $data = [
            'success' => true,
            'order' => $order
        ];

        return response()->json($data);
    }

    public function user_show(Request $request, Order $order)
    {
        $auth_user = Auth::getUser($request, Auth::USER);

        $data = [
            'success' => true,
            'order' => Order::where('id', $order->id)->with(['products', 'product'])
            ->where('user_id', $auth_user->id)->firstOrFail()
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function edit(Order $order)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateOrderRequest $request, Order $order)
    {
        $validated = $request->validated();

        $order->product_id = $validated['product_id'] ?? null;
		$order->user_id = $validated['user_id'] ?? null;
		$order->amount = $validated['amount'] ?? null;
		$order->status = $validated['status'] ?? 'pending';
		$order->type = $validated['type'] ?? 'sale';
        $order->quantity = $validated['quantity'] ?? 1;
        $order->end_subscription_date = $validated['end_subscription_date'] ?? null;

        $order->save();

        $data = [
            'success'       => true,
            'order'   => $order
        ];

        return response()->json($data);
    }

    public function change_status(OrderStatusChangeRequest $request, Order $order) {
        $validated = $request->validated();

        $order->status = $validated['status'];

        $order->save();

        switch($order->status) {
            case OrderStatusType::IN_DELIVERY:
                MailNotificationJob::dispatchAfterResponse(
                    $order->user,
                    new OrderInDeliveryNotification($order)
                );
                break;
            case OrderStatusType::CANCELED:
                MailNotificationJob::dispatchAfterResponse(
                    $order->user,
                    new OrderCanceledNotification($order)
                );
                break;
        }

        $data = [
            'success' => true,
            'status' => $order->status
        ];

        return response()->json($data, 200);
    }

    public function user_update(UpdateOrderRequest $request, Order $order)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
        $validated = $request->validated();
        $order = Order::where('id', $order->id)
        ->where('user_id', $auth_user->id)->firstOrFail();

        $order->product_id = $validated['product_id'] ?? null;
		$order->user_id = $validated['user_id'] ?? null;
		$order->amount = $validated['amount'] ?? null;
		$order->status = $validated['status'] ?? 'pending';
		$order->type = $validated['type'] ?? 'sale';
        $order->quantity = $validated['quanity'] ?? 1;
        $order->end_subscription_date = $validated['end_subscription_date'] ?? null;

        $order->user_id = $auth_user->id;

        $order->save();

        $data = [
            'success'       => true,
            'order'   => $order
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Order  $order
     * @return \Illuminate\Http\Response
     */
    public function destroy(Order $order)
    {
        $order->delete();

        $data = [
            'success' => true,
            'order' => $order
        ];

        return response()->json($data);
    }

    public function delete_product(Order $order, Product $product) {
        $order->products()->detach($product->id);

        $data = [
            'product' => $product,
            'order' => $order
        ];

        return response()->json($data, 200);
    }

    public function user_destroy(Request $request, Order $order)
    {
        $auth_user =  Auth::getUser($request, Auth::USER);
        $order = Order::where('id', $order->id)
        ->where('user_id', $auth_user->id)->firstOrFail();

        $order->delete();

        $data = [
            'success' => true,
            'order' => $order
        ];

        return response()->json($data);
    }
}

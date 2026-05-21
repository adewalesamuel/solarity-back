<?php
namespace App\Http\Controllers;

use App\Http\Auth;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Http\Requests\StoreCartRequest;
use App\Http\Requests\UpdateCartRequest;
use App\Models\Estimate;
use App\Models\User;

class CartController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
    	$carts = Cart::where('id', '>', -1)->with(['product', 'user'])
        ->orderBy('created_at', 'desc');

        if ($request->input('user_id'))
            $carts = $carts->where('user_id', $request->user_id);

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $carts = $carts->get();
        } else {
            $carts = $carts->paginate();
        }

        $data = [
            'success' => true,
            'carts' => $carts
        ];

        return response()->json($data);
    }

    public function user_index(Request $request)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
    	$carts = Cart::where('user_id', $auth_user?->id)
        ->orWhere('ip_address', $request->ip())
        ->with(['product'])->orderBy('created_at', 'desc');
        $amount = $carts->sum('amount');

        if ($request->input('page') == null ||
            $request->input('page') == '') {
            $carts = $carts->get();
        } else {
            $carts = $carts->paginate();
        }

        $data = [
            'success' => true,
            'carts' => $carts,
            'amount' => $amount
        ];

        return response()->json($data);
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
    public function store(StoreCartRequest $request)
    {
        $validated = $request->validated();

        $cart = new Cart;

        $cart->ip_address = $request->ip();
		$cart->product_id = $validated['product_id'] ?? null;
		$cart->user_id = $validated['user_id'] ?? null;
		$cart->quantity = $validated['quantity'] ?? null;

        $product = $cart->product;

        $cart->setQuantifiedAmount($product->primary_price);

        if (isset($cart->product->first_deposit_amount))
            $cart->addFirstDepositAmount($cart->product);

        $cart->amount = number_format($cart->amount, 2, '.', '');

        $cart->save();

        $data = [
            'success'       => true,
            'cart'   => $cart
        ];

        return response()->json($data);
    }

    public function user_store(StoreCartRequest $request)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
        $validated = $request->validated();

        $cart = new Cart;

        $cart->ip_address = $request->ip();
		$cart->product_id = $validated['product_id'] ?? null;
		$cart->quantity = $validated['quantity'] ?? null;
        $cart->user_id = $auth_user?->id ?? null;

        $product = $cart->product;

        $cart->setQuantifiedAmount($product->primary_price);

        if (isset($cart->product->first_deposit_amount))
            $cart->addFirstDepositAmount($cart->product);

        $cart->amount = number_format($cart->amount, 2, '.', '');

        $cart->save();

        $data = [
            'success'       => true,
            'cart'   => $cart
        ];

        return response()->json($data);
    }

    public function estimate_store(Request $request, Estimate $estimate) {
        $cart_list = $estimate->products->map(function($product) use($estimate) {
            return [
                'ip_address' => null,
                'product_id' => $product->id,
                'user_id' => $estimate->user_id,
                'quantity' => $product->pivot->quantity,
                'amount' => $product->pivot->quantity * $product->primary_price,
            ];
        })->toArray();

        Cart::insert($cart_list);

        $data = [
            'success' => true,
        ];

        return response()->json($data);
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Cart  $cart
     * @return \Illuminate\Http\Response
     */
    public function show(Cart $cart)
    {
        $data = [
            'success' => true,
            'cart' => $cart
        ];

        return response()->json($data);
    }

    public function user_show(Request $request, Cart $cart)
    {
        $auth_user = Auth::getUser($request, Auth::USER);

        $data = [
            'success' => true,
            'cart' => Cart::where('id', $cart->id)
            ->where('user_id', $auth_user?->id)->firstOrFail()
        ];

        return response()->json($data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Cart  $cart
     * @return \Illuminate\Http\Response
     */
    public function edit(Cart $cart)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Cart  $cart
     * @return \Illuminate\Http\Response
     */
    public function update(UpdateCartRequest $request, Cart $cart)
    {
        $validated = $request->validated();

        $cart->ip_address = $request->ip();
		$cart->product_id = $validated['product_id'] ?? null;
		$cart->user_id = $validated['user_id'] ?? null;
		$cart->quantity = $validated['quantity'] ?? null;

        $product = $cart->product;

        $cart->setQuantifiedAmount($product->primary_price);

        if (isset($cart->product->first_deposit_amount))
            $cart->addFirstDepositAmount($cart->product);

        $cart->amount = number_format($cart->amount, 2, '.', '');

        $cart->save();

        $data = [
            'success'       => true,
            'cart'   => $cart
        ];

        return response()->json($data);
    }

    public function user_update(UpdateCartRequest $request, Cart $cart)
    {
        $auth_user = Auth::getUser($request, Auth::USER);
        $validated = $request->validated();
        $cart = Cart::where('id', $cart->id)
        ->where('user_id', $auth_user?->id)->firstOrFail();

        $cart->ip_address = $request->ip();
		$cart->product_id = $validated['product_id'] ?? null;
		$cart->quantity = $validated['quantity'] ?? null;
        $cart->user_id = $auth_user?->id;

        $product = $cart->product;

        $cart->setQuantifiedAmount($product->primary_price);

        if (isset($cart->product->first_deposit_amount))
            $cart->addFirstDepositAmount($cart->product);

        $cart->amount = number_format($cart->amount, 2, '.', '');

        $cart->save();

        $data = [
            'success'       => true,
            'cart'   => $cart
        ];

        return response()->json($data);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Cart  $cart
     * @return \Illuminate\Http\Response
     */
    public function destroy(Cart $cart)
    {
        $cart->delete();

        $data = [
            'success' => true,
            'cart' => $cart
        ];

        return response()->json($data);
    }

    public function user_destroy(Request $request, Cart $cart)
    {
        $ip = $request->ip();
        $auth_user =  Auth::getUser($request, Auth::USER);
        $cart = Cart::where('id', $cart->id)->where(function($query) use($ip, $auth_user){
            return $query->where('user_id', $auth_user?->id)
            ->orWhere('ip_address', $ip);
        })->firstOrFail();

        $cart->forceDelete();

        $data = [
            'success' => true,
            'cart' => $cart
        ];

        return response()->json($data);
    }
}

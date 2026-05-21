<?php

use Illuminate\Support\Facades\Route;
use App\Models\Contract;
use App\Solarity\Solarity;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Support\Str;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\ParamController;
use App\Http\Controllers\ContractTypeController;
use App\Http\Controllers\DocumentTypeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MenuItemController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CityController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BlogCategoryController;
use App\Http\Controllers\ProductCategoryController;
use App\Http\Controllers\CourseCategoryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\Auth\ApiAdminAuthController;
use App\Http\Controllers\Auth\ApiUserAuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\AdresseController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\DeviceController;
use App\Http\Controllers\FaqCategoryController;
use App\Http\Controllers\FaqController;
use App\Http\Controllers\FileController;
use App\Http\Controllers\GiftController;
use App\Http\Controllers\PromoCodeController;
use App\Http\Controllers\VariationController;
use App\Http\Controllers\ProductVariationController;
use App\Http\Controllers\EstimateController;
use App\Http\Controllers\EstimateProductController;


/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::any('test/mail', function() {
    try {
        $user = App\Models\User::firstOrFail();
        $estimate = App\Models\Estimate::firstOrFail();
        // return new App\Mail\TestMail();
        return (new App\Notifications\NewEstimateNotification($user, $estimate))
        ->toMail($user);
    } catch (\Throwable $th) {
        throw $th;
    }
});

Route::any('test/pdf', function() {
    try {
        // $contract_type = ContractType::where('name', Solarity::SOLARITY_PLUS_CONTRACT_NAME)->firstOrFail();
        $file_name = Str::random(30) . ".pdf";
        $contract = Contract::first();

        $pdf = Pdf::loadView(Solarity::getContractViewName('solarity-plus'), [
            "user" => $contract->user,
            "order_amount" => 2,
            "date" => Carbon::parse($contract->created_at)
            ->locale(config('app.locale'))->isoFormat('LL')
        ]);

        $pdf->save($file_name, 'public');

        return config('app.url') . '/storage/' . $file_name;
    } catch (\Throwable $th) {
        throw $th;
    }
});

Route::get('tags',[TagController::class, 'index']);
Route::get('tags/{tag}', [TagController::class, 'show']);

Route::get('faq-categorys',[FaqCategoryController::class, 'index']);

Route::get('faq-categorys/{slug}/faqs',[FaqController::class, 'category_slug_index']);
Route::get('faqs',[FaqController::class, 'index']);

Route::get('countrys',[CountryController::class, 'index']);
Route::get('countrys/{country}', [CountryController::class, 'show']);

Route::get('params',[ParamController::class, 'index']);
Route::get('params/{param}', [ParamController::class, 'show']);

Route::get('menus',[MenuController::class, 'index']);
Route::get('menus/{menu}', [MenuController::class, 'show']);

Route::get('menu-items',[MenuItemController::class, 'index']);
Route::get('menu-items/{menu_item}', [MenuItemController::class, 'show']);
Route::get('menu-items/{menu_item}/menu-items', [MenuItemController::class, 'menu-item_index']);

Route::get('blog-categorys',[BlogCategoryController::class, 'index']);
Route::get('blog-categorys/{blog_category}', [BlogCategoryController::class, 'show']);
Route::get('blog-categorys/{blog_category}/blog-categorys', [BlogCategoryController::class, 'blog_category_index']);

Route::get('product-categorys',[ProductCategoryController::class, 'index']);
Route::get('product-categorys/{product_category}', [ProductCategoryController::class, 'show']);
Route::get('product-categorys/{product_category}/product-categorys', [ProductCategoryController::class, 'prodcut_category_index']);

Route::get('pages',[PageController::class, 'index']);
Route::get('pages/{page}', [PageController::class, 'show']);

Route::get('citys',[CityController::class, 'index']);
Route::get('citys/{city}', [CityController::class, 'show']);
Route::get('countrys/{country}/citys', [CountryController::class, 'cities']);

Route::post('contacts',[ContactController::class, 'store']);

Route::get('articles',[ArticleController::class, 'index']);
Route::get('articles/{article}', [ArticleController::class, 'show']);
Route::get('blog-categorys/{blog_category}/articles', [BlogCategoryController::class, 'article_index']);

Route::get('products',[ProductController::class, 'index']);
Route::get('products/{slug}', [ProductController::class, 'show_by_slug']);
Route::get('product-categorys/{product_category}/products', [ProductCategoryController::class, 'product_index']);
Route::get('batteries/latest', [ProductController::class, 'lastest_batterie']);


Route::post('login', [ApiUserAuthController::class, 'login']);
Route::post('register', [ApiUserAuthController::class, 'register']);
Route::post('forgot-password', [ApiUserAuthController::class, 'forgot_password']);
Route::post('reset-password', [ApiUserAuthController::class, 'reset_password'])->name('password.update');

Route::any('stripe-webhooks', [OrderController::class, 'stripe_webhooks']);

Route::post('promo-codes/{code}/check', [PromoCodeController::class, 'check']);
Route::get('gifts',[GiftController::class, 'index']);

Route::get('carts',[CartController::class, 'user_index']);
Route::post('carts',[CartController::class, 'user_store']);
Route::delete('carts/{cart}', [CartController::class, 'user_destroy']);

Route::middleware(['auth:sanctum', 'ability:user-access'])->group(function () {
    Route::post('logout', [ApiUserAuthController::class, 'logout']);

    Route::post('upload', [FileController::class, 'image_store']);

    Route::put('profile',[UserController::class, 'profile_update']);
    Route::get('profile',[UserController::class, 'profile_show']);

    Route::get('notifications',[UserController::class, 'notification_index']);
    Route::put('notifications/all/read',[UserController::class, 'notificaiton_read_all']);
    Route::put('notifications/{uuid}/read',[UserController::class, 'notification_read']);

    Route::get('contract-types',[ContractTypeController::class, 'index']);
    Route::get('contract-types/{contract_type}', [ContractTypeController::class, 'show']);

    Route::get('document-types',[DocumentTypeController::class, 'index']);
    Route::get('document-types/{document_type}', [DocumentTypeController::class, 'show']);

    Route::get('users/{user}', [UserController::class, 'show']);
    Route::put('users/{user}', [UserController::class, 'update']);

    Route::get('course-categorys',[CourseCategoryController::class, 'index']);
    Route::get('course-categorys/{course_category}', [CourseCategoryController::class, 'show']);
    Route::get('course-categorys/{course_category}/courses', [CourseCategoryController::class, 'course_index']);

    Route::get('courses',[CourseController::class, 'index']);
    Route::get('courses/{slug}', [CourseController::class, 'show_by_slug']);

    Route::get('orders',[OrderController::class, 'user_index']);
    Route::post('orders',[OrderController::class, 'user_store']);
    Route::get('orders/subscription',[OrderController::class, 'user_subscription_show']);
    Route::get('orders/{order}', [OrderController::class, 'user_show']);
    Route::get('orders/{order}/invoice', [OrderController::class, 'invoice']);
    Route::post('v2/orders',[OrderController::class, 'user_store_v2']);
    Route::post('orders/estimates',[OrderController::class, 'estimate_store']);

    Route::post('orders/payment-method', [OrderController::class, 'payment_method']);
    Route::post('orders/{order}/payment', [OrderController::class, 'payment']);

    Route::get('invoices',[InvoiceController::class, 'user_order_index']);
    Route::get('invoices/{number}', [InvoiceController::class, 'show_by_number']);

    Route::get('referrals',[ReferralController::class, 'user_index']);
    Route::post('referrals',[ReferralController::class, 'user_store']);
    Route::get('referrals/{referral}', [ReferralController::class, 'user_show']);

    Route::get('complaints',[ComplaintController::class, 'user_index']);
    Route::post('complaints',[ComplaintController::class, 'user_store']);
    Route::get('complaints/{complaint}', [ComplaintController::class, 'user_show']);
    Route::put('complaints/{complaint}', [ComplaintController::class, 'user_update']);

    Route::get('contracts',[ContractController::class, 'user_index']);
    Route::get('contracts/{contract}', [ContractController::class, 'user_show']);

    Route::get('documents',[DocumentController::class, 'user_index']);
    Route::post('documents',[DocumentController::class, 'user_store']);
    Route::get('documents/{document}', [DocumentController::class, 'user_show']);
    Route::put('documents/{document}', [DocumentController::class, 'user_update']);
    Route::delete('documents/{document}', [DocumentController::class, 'user_destroy']);

    Route::get('adresses',[AdresseController::class, 'user_index']);
    Route::post('adresses',[AdresseController::class, 'user_store']);
    Route::get('adresses/{adresse}', [AdresseController::class, 'user_show']);
    Route::put('adresses/{adresse}', [AdresseController::class, 'user_update']);
    Route::delete('adresses/{adresse}', [AdresseController::class, 'user_destroy']);

    Route::get('reviews',[ReviewController::class, 'index']);
    Route::post('reviews',[ReviewController::class, 'user_store']);
    Route::get('reviews/{review}', [ReviewController::class, 'user_show']);
    Route::put('reviews/{review}', [ReviewController::class, 'user_update']);
    Route::delete('reviews/{review}', [ReviewController::class, 'user_destroy']);

    Route::get('devices',[DeviceController::class, 'user_index']);
    Route::post('devices',[DeviceController::class, 'user_store']);
    Route::get('devices/{device}', [DeviceController::class, 'user_show']);
    Route::put('devices/{device}', [DeviceController::class, 'user_update']);
    Route::delete('devices/{device}', [DeviceController::class, 'user_destroy']);

    Route::get('estimates',[EstimateController::class, 'user_index']);
    Route::get('estimates/{estimate}', [EstimateController::class, 'show']);
    Route::get('estimates/{estimate}/products', [ProductController::class, 'estimate_index']);
});

Route::prefix('admin')->group(function() {
    Route::post('login', [ApiAdminAuthController::class, 'login']);

    Route::middleware(['auth:sanctum', 'ability:admin-access'])->group(function () {
        Route::post('logout', [ApiAdminAuthController::class, 'logout']);

        Route::get('analytics',[DashboardController::class, 'app_analytics']);

        Route::get('permissions',[PermissionController::class, 'index']);
        Route::post('permissions',[PermissionController::class, 'store']);
        Route::get('permissions/{permission}', [PermissionController::class, 'show']);
        Route::put('permissions/{permission}', [PermissionController::class, 'update']);
        Route::delete('permissions/{permission}', [PermissionController::class, 'destroy']);

        Route::post('upload', [FileController::class, 'image_store']);
        Route::post('upload-file', [FileController::class, 'file_store']);

        Route::get('tags',[TagController::class, 'index']);
        Route::post('tags',[TagController::class, 'store']);
        Route::get('tags/{tag}', [TagController::class, 'show']);
        Route::put('tags/{tag}', [TagController::class, 'update']);
        Route::delete('tags/{tag}', [TagController::class, 'destroy']);

        Route::get('roles',[RoleController::class, 'index']);
        Route::post('roles',[RoleController::class, 'store']);
        Route::get('roles/{role}', [RoleController::class, 'show']);
        Route::put('roles/{role}', [RoleController::class, 'update']);
        Route::delete('roles/{role}', [RoleController::class, 'destroy']);

        Route::get('countrys',[CountryController::class, 'index']);
        Route::post('countrys',[CountryController::class, 'store']);
        Route::get('countrys/{country}', [CountryController::class, 'show']);
        Route::put('countrys/{country}', [CountryController::class, 'update']);
        Route::delete('countrys/{country}', [CountryController::class, 'destroy']);

        Route::get('params',[ParamController::class, 'index']);
        Route::post('params',[ParamController::class, 'store']);
        Route::get('params/{param}', [ParamController::class, 'show']);
        Route::put('params/{param}', [ParamController::class, 'update']);
        Route::delete('params/{param}', [ParamController::class, 'destroy']);

        Route::get('contract-types',[ContractTypeController::class, 'index']);
        Route::post('contract-types',[ContractTypeController::class, 'store']);
        Route::get('contract-types/{contract_type}', [ContractTypeController::class, 'show']);
        Route::put('contract-types/{contract_type}', [ContractTypeController::class, 'update']);
        Route::delete('contract-types/{contract_type}', [ContractTypeController::class, 'destroy']);

        Route::get('document-types',[DocumentTypeController::class, 'index']);
        Route::post('document-types',[DocumentTypeController::class, 'store']);
        Route::get('document-types/{document_type}', [DocumentTypeController::class, 'show']);
        Route::put('document-types/{document_type}', [DocumentTypeController::class, 'update']);
        Route::delete('document-types/{document_type}', [DocumentTypeController::class, 'destroy']);

        Route::get('menus',[MenuController::class, 'index']);
        Route::post('menus',[MenuController::class, 'store']);
        Route::get('menus/{menu}', [MenuController::class, 'show']);
        Route::put('menus/{menu}', [MenuController::class, 'update']);
        Route::delete('menus/{menu}', [MenuController::class, 'destroy']);

        Route::get('menu-items',[MenuItemController::class, 'index']);
        Route::post('menu-items',[MenuItemController::class, 'store']);
        Route::get('menu-items/{menu_item}', [MenuItemController::class, 'show']);
        Route::put('menu-items/{menu_item}', [MenuItemController::class, 'update']);
        Route::delete('menu-items/{menu_item}', [MenuItemController::class, 'destroy']);

        Route::get('pages',[PageController::class, 'index']);
        Route::post('pages',[PageController::class, 'store']);
        Route::get('pages/{page}', [PageController::class, 'show']);
        Route::put('pages/{page}', [PageController::class, 'update']);
        Route::delete('pages/{page}', [PageController::class, 'destroy']);

        Route::get('citys',[CityController::class, 'index']);
        Route::post('citys',[CityController::class, 'store']);
        Route::get('citys/{city}', [CityController::class, 'show']);
        Route::put('citys/{city}', [CityController::class, 'update']);
        Route::delete('citys/{city}', [CityController::class, 'destroy']);

        Route::get('contacts',[ContactController::class, 'index']);
        Route::post('contacts',[ContactController::class, 'store']);
        Route::get('contacts/{contact}', [ContactController::class, 'show']);
        Route::put('contacts/{contact}', [ContactController::class, 'update']);
        Route::delete('contacts/{contact}', [ContactController::class, 'destroy']);

        Route::get('admins',[AdminController::class, 'index']);
        Route::post('admins',[AdminController::class, 'store']);
        Route::get('admins/{admin}', [AdminController::class, 'show']);
        Route::put('admins/{admin}', [AdminController::class, 'update']);
        Route::delete('admins/{admin}', [AdminController::class, 'destroy']);

        Route::get('users',[UserController::class, 'index']);
        Route::post('users',[UserController::class, 'store']);
        Route::get('users/{user}', [UserController::class, 'show']);
        Route::put('users/{user}', [UserController::class, 'update']);
        Route::delete('users/{user}', [UserController::class, 'destroy']);

        Route::get('blog-categorys',[BlogCategoryController::class, 'index']);
        Route::post('blog-categorys',[BlogCategoryController::class, 'store']);
        Route::get('blog-categorys/{blog_category}', [BlogCategoryController::class, 'show']);
        Route::put('blog-categorys/{blog_category}', [BlogCategoryController::class, 'update']);
        Route::delete('blog-categorys/{blog_category}', [BlogCategoryController::class, 'destroy']);

        Route::get('product-categorys',[ProductCategoryController::class, 'index']);
        Route::post('product-categorys',[ProductCategoryController::class, 'store']);
        Route::get('product-categorys/{product_category}', [ProductCategoryController::class, 'show']);
        Route::put('product-categorys/{product_category}', [ProductCategoryController::class, 'update']);
        Route::delete('product-categorys/{product_category}', [ProductCategoryController::class, 'destroy']);

        Route::get('course-categorys',[CourseCategoryController::class, 'index']);
        Route::post('course-categorys',[CourseCategoryController::class, 'store']);
        Route::get('course-categorys/{course_category}', [CourseCategoryController::class, 'show']);
        Route::put('course-categorys/{course_category}', [CourseCategoryController::class, 'update']);
        Route::delete('course-categorys/{course_category}', [CourseCategoryController::class, 'destroy']);

        Route::get('articles',[ArticleController::class, 'index']);
        Route::post('articles',[ArticleController::class, 'store']);
        Route::get('articles/{article}', [ArticleController::class, 'show']);
        Route::put('articles/{article}', [ArticleController::class, 'update']);
        Route::delete('articles/{article}', [ArticleController::class, 'destroy']);

        Route::get('products',[ProductController::class, 'index']);
        Route::post('products',[ProductController::class, 'store']);
        Route::get('products/{product}', [ProductController::class, 'show']);
        Route::put('products/{product}', [ProductController::class, 'update']);
        Route::delete('products/{product}', [ProductController::class, 'destroy']);

        Route::get('courses',[CourseController::class, 'index']);
        Route::post('courses',[CourseController::class, 'store']);
        Route::get('courses/{course}', [CourseController::class, 'show']);
        Route::put('courses/{course}', [CourseController::class, 'update']);
        Route::delete('courses/{course}', [CourseController::class, 'destroy']);

        Route::get('orders',[OrderController::class, 'index']);
        Route::post('orders',[OrderController::class, 'store']);
        Route::post('orders/products', [OrderController::class, 'product_store']);
        Route::post('orders/carts', [OrderController::class, 'cart_store']);
        Route::get('orders/{order}', [OrderController::class, 'show']);
        Route::put('orders/{order}', [OrderController::class, 'update']);
        Route::delete('orders/{order}', [OrderController::class, 'destroy']);
        Route::put('orders/{order}/change-status', [OrderController::class, 'change_status']);
        Route::delete('orders/{order}/products/{product}', [OrderController::class, 'delete_product']);

        Route::get('invoices',[InvoiceController::class, 'index']);
        Route::post('invoices',[InvoiceController::class, 'store']);
        Route::get('invoices/{invoice}', [InvoiceController::class, 'show']);
        Route::put('invoices/{invoice}', [InvoiceController::class, 'update']);
        Route::delete('invoices/{invoice}', [InvoiceController::class, 'destroy']);

        Route::get('referrals',[ReferralController::class, 'index']);
        Route::post('referrals',[ReferralController::class, 'store']);
        Route::get('referrals/{referral}', [ReferralController::class, 'show']);
        Route::put('referrals/{referral}', [ReferralController::class, 'update']);
        Route::delete('referrals/{referral}', [ReferralController::class, 'destroy']);

        Route::get('complaints',[ComplaintController::class, 'index']);
        Route::post('complaints',[ComplaintController::class, 'store']);
        Route::get('complaints/{complaint}', [ComplaintController::class, 'show']);
        Route::put('complaints/{complaint}', [ComplaintController::class, 'update']);
        Route::delete('complaints/{complaint}', [ComplaintController::class, 'destroy']);

        Route::get('contracts',[ContractController::class, 'index']);
        Route::post('contracts',[ContractController::class, 'store']);
        Route::get('contracts/{contract}', [ContractController::class, 'show']);
        Route::put('contracts/{contract}', [ContractController::class, 'update']);
        Route::delete('contracts/{contract}', [ContractController::class, 'destroy']);

        Route::get('documents',[DocumentController::class, 'index']);
        Route::post('documents',[DocumentController::class, 'store']);
        Route::get('documents/{document}', [DocumentController::class, 'show']);
        Route::put('documents/{document}', [DocumentController::class, 'update']);
        Route::delete('documents/{document}', [DocumentController::class, 'destroy']);

        Route::get('adresses',[AdresseController::class, 'index']);
        Route::post('adresses',[AdresseController::class, 'store']);
        Route::get('adresses/{adresse}', [AdresseController::class, 'show']);
        Route::put('adresses/{adresse}', [AdresseController::class, 'update']);
        Route::delete('adresses/{adresse}', [AdresseController::class, 'destroy']);

        Route::get('reviews',[ReviewController::class, 'index']);
        Route::post('reviews',[ReviewController::class, 'store']);
        Route::get('reviews/{review}', [ReviewController::class, 'show']);
        Route::put('reviews/{review}', [ReviewController::class, 'update']);
        Route::delete('reviews/{review}', [ReviewController::class, 'destroy']);

        Route::get('devices',[DeviceController::class, 'index']);
        Route::post('devices',[DeviceController::class, 'store']);
        Route::get('devices/{device}', [DeviceController::class, 'show']);
        Route::put('devices/{device}', [DeviceController::class, 'update']);
        Route::delete('devices/{device}', [DeviceController::class, 'destroy']);

        Route::get('faq-categorys',[FaqCategoryController::class, 'index']);
        Route::post('faq-categorys',[FaqCategoryController::class, 'store']);
        Route::get('faq-categorys/{faq_category}', [FaqCategoryController::class, 'show']);
        Route::put('faq-categorys/{faq_category}', [FaqCategoryController::class, 'update']);
        Route::delete('faq-categorys/{faq_category}', [FaqCategoryController::class, 'destroy']);

        Route::get('faqs',[FaqController::class, 'index']);
        Route::post('faqs',[FaqController::class, 'store']);
        Route::get('faqs/{faq}', [FaqController::class, 'show']);
        Route::put('faqs/{faq}', [FaqController::class, 'update']);
        Route::delete('faqs/{faq}', [FaqController::class, 'destroy']);

        Route::get('promo-codes',[PromoCodeController::class, 'index']);
        Route::post('promo-codes',[PromoCodeController::class, 'store']);
        Route::get('promo-codes/{promo_code}', [PromoCodeController::class, 'show']);
        Route::put('promo-codes/{promo_code}', [PromoCodeController::class, 'update']);
        Route::delete('promo-codes/{promo_code}', [PromoCodeController::class, 'destroy']);

        Route::get('gifts',[GiftController::class, 'index']);
        Route::post('gifts',[GiftController::class, 'store']);
        Route::get('gifts/{gift}', [GiftController::class, 'show']);
        Route::put('gifts/{gift}', [GiftController::class, 'update']);
        Route::delete('gifts/{gift}', [GiftController::class, 'destroy']);

        Route::get('carts',[CartController::class, 'index']);
        Route::post('carts',[CartController::class, 'store']);
        Route::post('carts/estimates/{estimate}', [CartController::class, 'estimate_store']);
        Route::get('carts/{cart}', [CartController::class, 'show']);
        Route::put('carts/{cart}', [CartController::class, 'update']);
        Route::delete('carts/{cart}', [CartController::class, 'destroy']);

        Route::get('variations',[VariationController::class, 'index']);
        Route::post('variations',[VariationController::class, 'store']);
        Route::get('variations/{variation}', [VariationController::class, 'show']);
        Route::put('variations/{variation}', [VariationController::class, 'update']);
        Route::delete('variations/{variation}', [VariationController::class, 'destroy']);

        Route::get('product-variations',[ProductVariationController::class, 'index']);
        Route::post('product-variations',[ProductVariationController::class, 'store']);
        Route::get('product-variations/{product_variation}', [ProductVariationController::class, 'show']);
        Route::put('product-variations/{product_variation}', [ProductVariationController::class, 'update']);
        Route::delete('product-variations/{product_variation}', [ProductVariationController::class, 'destroy']);

        Route::get('estimates',[EstimateController::class, 'index']);
        Route::post('estimates',[EstimateController::class, 'store']);
        Route::post('estimates/mail-send', [EstimateController::class, 'mail_send']);
        Route::get('estimates/{estimate}', [EstimateController::class, 'show']);
        Route::put('estimates/{estimate}', [EstimateController::class, 'update']);
        Route::delete('estimates/{estimate}', [EstimateController::class, 'destroy']);
        Route::get('estimates/{estimate}/products', [ProductController::class, 'estimate_index']);

        Route::get('estimates/{estimate}/products/{product}', [EstimateProductController::class, 'show']);
        Route::put('estimates/{estimate}/products/{product}', [EstimateProductController::class, 'update']);
        Route::delete('estimates/{estimate}/products/{product}', [EstimateProductController::class, 'destroy']);

        Route::post('estimate-products',[EstimateProductController::class, 'store']);
    });
});




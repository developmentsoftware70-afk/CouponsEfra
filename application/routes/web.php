<?php

use App\Lib\Router;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WebhookController;

Route::get('/clear', function(){
    \Illuminate\Support\Facades\Artisan::call('optimize:clear');
});

Route::get('/debug-home', function() {
    $report = [];
    try {
        $controller = new \App\Http\Controllers\SiteController();
        $res = $controller->index();
        $report['controller'] = 'OK: ' . get_class($res);
    } catch (\Throwable $e) {
        $report['error'] = $e->getMessage();
        $report['file'] = $e->getFile() . ':' . $e->getLine();
        $report['trace'] = array_slice(explode("\n", $e->getTraceAsString()), 0, 10);
    }
    return response()->json($report);
});

// User Support Ticket
Route::controller('TicketController')->prefix('ticket')->group(function () {
    Route::get('/', 'supportTicket')->name('ticket');
    Route::get('/new', 'openSupportTicket')->name('ticket.open');
    Route::post('/create', 'storeSupportTicket')->name('ticket.store');
    Route::get('/view/{ticket}', 'viewTicket')->name('ticket.view');
    Route::post('/reply/{ticket}', 'replyTicket')->name('ticket.reply');
    Route::post('/close/{ticket}', 'closeTicket')->name('ticket.close');
    Route::get('/download/{ticket}', 'ticketDownload')->name('ticket.download');
});



Route::controller('SiteController')->group(function () {
    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'contactSubmit');
    Route::get('/change/{lang?}', 'changeLanguage')->name('lang');

    Route::get('cookie-policy', 'cookiePolicy')->name('cookie.policy');

    Route::get('/cookie/accept', 'cookieAccept')->name('cookie.accept');

    // blog
    Route::get('/blog', 'blog')->name('blog');;
    Route::get('blog/{slug}/{id}', 'blogDetails')->name('blog.details');

    Route::get('policy/{slug}/{id}', 'policyPages')->name('policy.pages');

    Route::get('placeholder-image/{size}', 'placeholderImage')->name('placeholder.image');
    Route::get('get/modal/info','getModalInfo')->name('get.modal.info');
    // for deal popup
    Route::get('get/modal/deal-info','getModalDealInfo')->name('get.modal.dealInfo');

    // exclusive coupon
    Route::get('/exclusive-coupons', 'exclusiveCoupon')->name('exclusive.coupons');
    Route::get('/coupons', 'coupons')->name('coupon');
   
    // category
    Route::get('/categories', 'categories')->name('categories');

    Route::get('/category/coupons/{id}', 'categoryCoupons')->name('category.coupons');
    Route::get('/store/coupons/{id}', 'storeCoupons')->name('store.coupons');
    // deals and deals category
    Route::get('/deals-categories', 'dealsCategories')->name('deals.categories');
    Route::get('/deals-category/deals/{id}', 'categoryDeals')->name('category.deals');

    // feature coupon
    Route::get('/feature-coupons', 'featureCoupon')->name('feature.coupons');

    // cashback coupon
    Route::get('/cashback-coupons', 'cashbackCoupon')->name('cashback.coupons');

    // affiliate
    Route::get('/affiliates', 'affiliate')->name('affiliate');
    // Earning
    Route::get('/earnings', 'earning')->name('earning');

    // feature store
    Route::get('/top-store', 'featureStore')->name('feature.store');
    Route::get('/brands', 'brands')->name('brands');

    // latest coupon
    Route::get('/latest-coupons', 'latestCoupon')->name('latest.coupons');

    // popular coupon
    Route::get('/popular-coupons', 'popularCoupon')->name('popular.coupons');

    // popular coupon
    Route::get('/sale-coupons', 'saleCoupon')->name('sale.coupons');

    // popular deal
    Route::get('/popular-deals', 'popularDeal')->name('popular.deals');
    Route::get('/deals', 'deals')->name('deal');
    Route::get('deal/filter', 'dealFilter')->name('deal.filtered');

    // coupon filter
    Route::get('exclusive/coupon/filter', 'exclusiveCouponFilter')->name('exclusive.coupon.filtered');
    Route::get('/feature/coupon/filter', 'featureCouponFilter')->name('feature.coupon.filtered');
    Route::get('coupon/filter', 'couponFilter')->name('coupon.filtered');

    //Single coupon Search 
    Route::get('coupon/search', 'singleCouponSearch')->name('single.coupon.search');
    Route::get('search/suggest', 'searchSuggest')->name('search.suggest');

    // subscriber
    Route::post('/subscribe','subscribe')->name('subscribe');

    Route::get('/coupon/{slug}', 'couponDetails')->name('coupon.details');
    Route::get('/coupon-details/{id}', 'couponDetails');
    Route::get('/deal-details/{id}', 'dealDetails')->name('deal.details');
    Route::get('/go/{id}', 'goStore')->name('coupon.redirect');
    Route::get('/deal/go/{id}', 'goDeal')->name('deal.redirect');
    Route::get('/slider/go/{id}', 'goSlider')->name('slider.redirect');
    Route::get('/sitemap.xml', 'sitemap')->name('sitemap');
    Route::get('/{slug}', 'pages')->name('pages');
    Route::get('/', 'index')->name('home');
});



// Google Auth Routes
Route::get('/api/auth/google/redirect', [\App\Http\Controllers\SocialLoginController::class, 'redirect'])->name('google.redirect');
Route::get('/api/auth/google/callback', [\App\Http\Controllers\SocialLoginController::class, 'callback'])->name('google.callback');

// Cross-tab Auth Sync Endpoint
Route::get('/api/check-auth', function () {
    return response()->json([
        'logged_in' => auth()->check(),
    ]);
})->name('check.auth');

// Merchant Order Webhook / Postback (GET & POST)
Route::match(['get', 'post'], '/api/webhook/order', [WebhookController::class, 'handleMerchantCallback'])->name('webhook.order');
Route::match(['get', 'post'], '/affiliate/postback', [WebhookController::class, 'handleMerchantCallback'])->name('affiliate.postback');


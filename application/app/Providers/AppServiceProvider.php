<?php

namespace App\Providers;

use App\Models\AdminNotification;
use App\Models\Deposit;
use App\Models\Coupon;
use App\Models\Deal;
use App\Models\Frontend;
use App\Models\Language;
use App\Models\SupportTicket;
use App\Models\User;
use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register(): void
    {

    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        $sessionPath = storage_path('framework/sessions');
        if (!is_dir($sessionPath)) {
            @mkdir($sessionPath, 0777, true);
        }
        $cacheDataPath = storage_path('framework/cache/data');
        if (!is_dir($cacheDataPath)) {
            @mkdir($cacheDataPath, 0777, true);
        }
        $viewsPath = storage_path('framework/views');
        if (!is_dir($viewsPath)) {
            @mkdir($viewsPath, 0777, true);
        }
        @chmod(storage_path('framework/cache'), 0777);
        @chmod($cacheDataPath, 0777);
        @chmod($viewsPath, 0777);
        @chmod($sessionPath, 0777);

        if (!app()->runningInConsole() && app()->bound('request')) {
            $isLocalhost = in_array(request()->getHost(), ['127.0.0.1', 'localhost']) || str_starts_with(request()->getHost(), '192.168.');
            if (!$isLocalhost && (request()->header('x-forwarded-proto') === 'https' || str_contains(request()->url(), 'https://') || app()->environment('production'))) {
                \Illuminate\Support\Facades\URL::forceScheme('https');
            }
        }

        $general = null;
        try {
            $general = gs();
            $activeTemplate = activeTemplate();
            $viewShare['general'] = $general;
            $viewShare['activeTemplate'] = $activeTemplate;
            $viewShare['activeTemplateTrue'] = activeTemplate(true);
            $viewShare['language'] = \Illuminate\Support\Facades\Cache::remember('all_languages', 86400, function() {
                return Language::all();
            });
            $viewShare['emptyMessage'] = 'No data';
            view()->share($viewShare);
        } catch (\Throwable $e) {
            // Gracefully handle build time / uninitialized database
        }
        
        view()->composer('admin.components.tabs.user', function ($view) {
            $view->with([
                'bannedUsersCount'          => User::banned()->count(),
                'emailUnverifiedUsersCount' => User::emailUnverified()->count(),
                'mobileUnverifiedUsersCount'=> User::mobileUnverified()->count(),

            ]);
        });
        
        view()->composer('admin.components.sidenav', function ($view) {
            $view->with([
                'bannedUsersCount'           => User::banned()->count(),
                'emailUnverifiedUsersCount' => User::emailUnverified()->count(),
                'mobileUnverifiedUsersCount'   => User::mobileUnverified()->count(),
                'pendingTicketCount'         => SupportTicket::whereIN('status', [0,2])->count(),
                'pendingDepositsCount'    => Deposit::pending()->count(),
            ]);
        });
        view()->composer('admin.components.tabs.deposit', function ($view) {
            $view->with([
                'pendingDepositsCount'    => Deposit::pending()->count(),
            ]);
        });
        
            
        view()->composer('admin.components.tabs.ticket', function ($view) {
            $view->with([
                'pendingTicketCount'         => SupportTicket::whereIN('status', [0,2])->count(),
            ]);
        });

        view()->composer('admin.components.topnav', function ($view) {
            $view->with([
                'adminNotifications'=>AdminNotification::where('read_status',0)->with('user')->orderBy('id','desc')->take(10)->get(),
                'adminNotificationCount'=>AdminNotification::where('read_status',0)->count(),
            ]);
        });

        view()->composer('admin.components.tabs.coupon', function ($view) {
            $view->with([
                'pendingCoupon'=> Coupon::where('status',0)->count(),
                'approvedCoupon'=> Coupon::where('status',1)->count(),
                'allCoupon'=> Coupon::count(),
               
            ]);
        });
        view()->composer('admin.components.tabs.deal', function ($view) {
            $view->with([
                'pendingDeal'=> Deal::where('status',0)->count(),
                'approvedDeal'=> Deal::where('status',1)->count(),
                'allDeal'=> Deal::count(),
               
            ]);
        });
        view()->composer('includes.seo', function ($view) {
            $seo = getContent('seo.data', true);
            $view->with([
                'seo' => $seo ? $seo->data_values : $seo,
            ]);
        });

        $isLocalHostEnv = in_array(request()->getHost() ?? '', ['127.0.0.1', 'localhost']) || str_starts_with(request()->getHost() ?? '', '192.168.');
        if (!empty($general?->force_ssl) && !$isLocalHostEnv) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }


        Paginator::useBootstrapFour();
    }
}

<?php

namespace App\Providers;

use App\Models\Application;
use App\Models\InvoicePayment;
use App\Models\PostBulletin;
use App\Models\SafeguardTicket;
use App\Models\SiteSetting;
use App\Policies\ApplicationPolicy;
use App\Policies\InvoicePaymentPolicy;
use App\Policies\PostBulletinPolicy;
use App\Policies\SafeguardTicketPolicy;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::policy(Application::class, ApplicationPolicy::class);
        Gate::policy(SafeguardTicket::class, SafeguardTicketPolicy::class);
        Gate::policy(InvoicePayment::class, InvoicePaymentPolicy::class);
        Gate::policy(PostBulletin::class, PostBulletinPolicy::class);

        View::composer('*', function ($view) {
            static $settings = null;

            if ($settings === null) {
                try {
                    $settings = Schema::hasTable('site_settings')
                        ? SiteSetting::allKeyed()
                        : [];
                } catch (\Throwable) {
                    $settings = [];
                }
            }

            $view->with('siteSettings', $settings);
        });
    }
}

<?php

namespace App\Providers;

use App\Enums\ContactMessageStatus;
use App\Enums\LogoPlacement;
use App\Models\ContactMessage;
use App\Models\NewsFlash;
use App\Models\Setting;
use Illuminate\Contracts\View\View as ViewContract;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Password::defaults(fn (): Password => Password::min(12)->max(72));

        Route::resourceVerbs(['create' => 'nouveau', 'edit' => 'modifier']);

        View::composer('components.layout', function (ViewContract $view): void {
            $view->with('logoSize', rescue(fn (): int => Setting::logoSize(LogoPlacement::Site), LogoPlacement::Site->defaultSize(), report: false));
        });

        View::composer('components.site-header', function (ViewContract $view): void {
            $view->with('newsFlashes', rescue(fn (): Collection => NewsFlash::forBanner(), new Collection, report: false));
        });

        View::composer('components.admin.layout', function (ViewContract $view): void {
            $view->with([
                'logoSize' => Setting::logoSize(LogoPlacement::Sidebar),
                'unreadCount' => ContactMessage::query()->withStatus(ContactMessageStatus::Unread)->count(),
                'unreadMessages' => ContactMessage::query()->withStatus(ContactMessageStatus::Unread)->latest()->limit(4)->get(),
            ]);
        });
    }
}

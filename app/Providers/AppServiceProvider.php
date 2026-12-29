<?php

namespace App\Providers;

use App\Enums\ContactMessageStatus;
use App\Models\Article;
use App\Models\ContactMessage;
use Illuminate\Contracts\View\View as ViewContract;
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

        View::composer('components.site-header', function (ViewContract $view): void {
            $view->with('latestArticle', rescue(fn () => Article::query()->published()->newest()->first(), report: false));
        });

        View::composer('components.admin.layout', function (ViewContract $view): void {
            $view->with([
                'unreadCount' => ContactMessage::query()->withStatus(ContactMessageStatus::Unread)->count(),
                'unreadMessages' => ContactMessage::query()->withStatus(ContactMessageStatus::Unread)->latest()->limit(4)->get(),
            ]);
        });
    }
}

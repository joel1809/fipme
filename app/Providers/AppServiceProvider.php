<?php

namespace App\Providers;

use App\Enums\ContactMessageStatus;
use App\Enums\LogoPlacement;
use App\Enums\SizePlacement;
use App\Enums\SocialIconPlacement;
use App\Models\Activity;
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
            $view->with([
                'logoSize' => $this->siteSize(LogoPlacement::Site),
                'socialIconSize' => $this->siteSize(SocialIconPlacement::TopBar),
                'socialButtonSize' => $this->siteSize(SocialIconPlacement::Buttons),
                'socialLinks' => $this->siteSocialLinks(),
            ]);
        });

        View::composer('components.site-header', function (ViewContract $view): void {
            $view->with('newsFlashes', rescue(fn (): Collection => NewsFlash::forBanner(), new Collection, report: false));
        });

        View::composer('components.activities-section', function (ViewContract $view): void {
            $view->with('activities', rescue(fn (): Collection => Activity::query()->visible()->ordered()->get(), new Collection, report: false));
        });

        View::composer('components.admin.layout', function (ViewContract $view): void {
            $view->with([
                'logoSize' => Setting::size(LogoPlacement::Sidebar),
                'unreadCount' => ContactMessage::query()->withStatus(ContactMessageStatus::Unread)->count(),
                'unreadMessages' => ContactMessage::query()->withStatus(ContactMessageStatus::Unread)->latest()->limit(4)->get(),
            ]);
        });
    }

    /**
     * The public pages keep their usual sizes when the database cannot be read.
     */
    private function siteSize(SizePlacement $placement): int
    {
        return rescue(fn (): int => Setting::size($placement), $placement->defaultSize(), report: false);
    }

    /**
     * The public pages keep their usual links when the database cannot be read.
     *
     * @return array<string, string> The address for each social network that the site shows.
     */
    private function siteSocialLinks(): array
    {
        return array_filter(rescue(fn (): array => Setting::socialLinks(), fn (): array => config('fipme.site.social'), report: false));
    }
}

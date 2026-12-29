<?php

namespace App\Http\Controllers\Admin;

use App\Enums\ArticleCategory;
use App\Enums\ArticleStatus;
use App\Enums\ContactMessageStatus;
use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'publishedCount' => Article::query()->published()->count(),
            'draftCount' => Article::query()->withStatus(ArticleStatus::Draft)->count(),
            'scheduledCount' => Article::query()->withStatus(ArticleStatus::Scheduled)->count(),
            'withoutBodyCount' => Article::query()->whereNull('body')->count(),
            'unreadCount' => ContactMessage::query()->withStatus(ContactMessageStatus::Unread)->count(),
            'toHandleCount' => ContactMessage::query()->whereNull('handled_at')->count(),
            'months' => $this->publicationsByMonth(),
            'categories' => $this->publicationsByCategory(),
            'latestMessages' => ContactMessage::query()->latest()->limit(5)->get(),
            'latestArticles' => Article::query()->latest('updated_at')->latest('id')->limit(5)->get(),
        ]);
    }

    /**
     * @return Collection<int, array{label: string, short: string, total: int}>
     */
    private function publicationsByMonth(): Collection
    {
        $firstMonth = now()->startOfMonth()->subMonths(11);

        $totals = Article::query()
            ->published()
            ->where('published_at', '>=', $firstMonth)
            ->pluck('published_at')
            ->countBy(fn ($date): string => $date->format('Y-m'));

        return Collection::times(12, function (int $position) use ($firstMonth, $totals): array {
            $month = $firstMonth->copy()->addMonths($position - 1)->locale('fr');

            return [
                'label' => $month->isoFormat('MMMM YYYY'),
                'short' => $month->isoFormat('MMM'),
                'total' => $totals->get($month->format('Y-m'), 0),
            ];
        });
    }

    /**
     * @return Collection<int, array{category: ArticleCategory, total: int}>
     */
    private function publicationsByCategory(): Collection
    {
        $totals = Article::query()
            ->published()
            ->toBase()
            ->selectRaw('category, count(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        return collect(ArticleCategory::cases())
            ->map(fn (ArticleCategory $category): array => ['category' => $category, 'total' => (int) $totals->get($category->value, 0)])
            ->sortByDesc('total')
            ->values();
    }
}

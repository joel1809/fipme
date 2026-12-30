<?php

namespace Database\Seeders;

use App\Enums\ActivityIcon;
use App\Models\Activity;
use Illuminate\Database\Seeder;

class ActivitySeeder extends Seeder
{
    /**
     * Only fills an empty table: running it again never brings back what an administrator deleted.
     */
    public function run(): void
    {
        if (Activity::query()->exists()) {
            return;
        }

        foreach ($this->activities() as $index => $activity) {
            Activity::create([...$activity, 'position' => $index + 1]);
        }
    }

    /**
     * @return list<array{title: string, icon: ActivityIcon, text: string}>
     */
    private function activities(): array
    {
        return [
            ['title' => 'JNPPME', 'icon' => ActivityIcon::Event, 'text' => 'Les Journées Nationales Promotionnelles des PME, grand rendez-vous annuel de la fédération.'],
            ['title' => 'JERPME', 'icon' => ActivityIcon::Region, 'text' => 'Les Journées Économiques Régionales, au plus près des entreprises de l’intérieur du pays.'],
            ['title' => 'Ateliers', 'icon' => ActivityIcon::Training, 'text' => 'Des ateliers de renforcement des capacités pour les dirigeants et leurs équipes.'],
            ['title' => 'Caravane', 'icon' => ActivityIcon::Caravan, 'text' => 'Une caravane de formation itinérante à la rencontre des entrepreneurs.'],
            ['title' => 'Financement', 'icon' => ActivityIcon::Funding, 'text' => 'Une journée dédiée au financement, portée par la commission Genre et Femme.'],
        ];
    }
}

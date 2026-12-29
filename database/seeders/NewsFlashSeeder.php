<?php

namespace Database\Seeders;

use App\Models\NewsFlash;
use Illuminate\Database\Seeder;

class NewsFlashSeeder extends Seeder
{
    /**
     * Only fills an empty table: running it again never brings back what an administrator deleted.
     */
    public function run(): void
    {
        if (NewsFlash::query()->exists()) {
            return;
        }

        foreach ($this->flashes() as [$text, $route]) {
            NewsFlash::create(['text' => $text, 'url' => route($route), 'starts_on' => today()]);
        }
    }

    /**
     * @return list<array{string, string}>
     */
    private function flashes(): array
    {
        return [
            ['Entreprises : adhérez à la FIPME', 'membership.companies'],
            ['Projet INSER-PHARM : formation et insertion de 150 jeunes dans les métiers de la pharmacie', 'projects.inser-pharm'],
        ];
    }
}

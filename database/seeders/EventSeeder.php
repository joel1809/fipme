<?php

namespace Database\Seeders;

use App\Models\Document;
use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    /**
     * Only fills an empty table: running it again never brings back what an administrator deleted.
     */
    public function run(): void
    {
        if (Event::query()->exists()) {
            return;
        }

        Event::create([
            'title' => 'JNPPME 2026 – 12e édition',
            'year' => 2026,
            'place' => 'Abidjan',
            'text' => 'Produire et transformer localement : les filières stratégiques de la souveraineté économique.',
            'url' => 'https://jnppme.ci/',
            'document_id' => Document::latestPublication()?->id,
        ]);

        Event::create([
            'title' => 'JNPPME 2025 – 11e édition',
            'year' => 2025,
            'starts_on' => '2025-07-28',
            'ends_on' => '2025-07-29',
            'place' => 'Sofitel Abidjan Hôtel Ivoire',
            'text' => 'Une édition tournée vers l’innovation et l’inclusion au service des PME.',
        ]);

        Event::create([
            'title' => 'JNPPME 2024 – 10e édition',
            'year' => 2024,
            'starts_on' => '2024-11-07',
            'ends_on' => '2024-11-08',
            'place' => 'Patinoire du Sofitel Abidjan Hôtel Ivoire',
        ]);

        Event::create([
            'title' => 'JNPPME 2023 – 9e édition',
            'year' => 2023,
            'starts_on' => '2023-11-23',
            'ends_on' => '2023-11-25',
            'place' => 'Ivoire Golf Club, Abidjan',
        ]);
    }
}

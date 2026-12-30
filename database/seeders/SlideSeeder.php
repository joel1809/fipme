<?php

namespace Database\Seeders;

use App\Models\Slide;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class SlideSeeder extends Seeder
{
    /**
     * Only fills an empty table: running it again never brings back what an administrator deleted.
     */
    public function run(): void
    {
        if (Slide::query()->exists()) {
            return;
        }

        foreach ($this->slides() as $index => $slide) {
            $image = 'slides/'.basename($slide['image']);

            // The theme keeps its own image: the copy can be replaced or deleted from the administration.
            Storage::disk('uploads')->put($image, File::get(public_path('theme/assets/images/'.$slide['image'])));

            Slide::create([...$slide, 'image' => $image, 'position' => $index + 1]);
        }
    }

    /**
     * @return list<array{image: string, subtitle: string, title: string, highlight: string, text: string, button_label: string, url: string}>
     */
    private function slides(): array
    {
        return [
            [
                'image' => 'project/4.webp',
                'subtitle' => 'JNPPME 2026',
                'title' => 'Produire et transformer',
                'highlight' => 'localement',
                'text' => 'Les filières stratégiques de la souveraineté économique, au cœur de la 12e édition des journées nationales des PME.',
                'button_label' => 'Découvrir l’événement',
                'url' => route('events', absolute: false),
            ],
            [
                'image' => 'project/6.webp',
                'subtitle' => 'Au rendez-vous des champions',
                'title' => 'De la PME au',
                'highlight' => 'champion',
                'text' => 'Gouvernance, capital humain et posture entrepreneuriale : la FIPME aide les entreprises à changer d’échelle.',
                'button_label' => 'Voir nos missions',
                'url' => route('missions', absolute: false),
            ],
            [
                'image' => 'blog/20.webp',
                'subtitle' => 'Accompagner les PME',
                'title' => 'Financer ceux qui',
                'highlight' => 'entreprennent',
                'text' => 'Nous appuyons les politiques publiques pour faire des PME une vraie force du développement économique.',
                'button_label' => 'Rejoindre la fédération',
                'url' => route('membership.companies', absolute: false),
            ],
        ];
    }
}

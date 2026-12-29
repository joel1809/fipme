<?php

namespace Database\Seeders;

use App\Enums\DocumentCategory;
use App\Models\Document;
use Illuminate\Database\Seeder;

class DocumentSeeder extends Seeder
{
    /**
     * Only fills an empty table: running it again never brings back what an administrator deleted.
     */
    public function run(): void
    {
        if (Document::query()->exists()) {
            return;
        }

        foreach ($this->documents() as [$title, $category, $year, $path]) {
            Document::create(['title' => $title, 'category' => $category, 'year' => $year, 'path' => $path]);
        }
    }

    /**
     * @return list<array{string, DocumentCategory, int, string|null}>
     */
    private function documents(): array
    {
        return [
            ['Magazine JNPPME 2026 – 12e édition', DocumentCategory::Publications, 2026, '2026/12/MAGAZINE-JNPPME-2026-FIPME-00.pdf'],
            ['Statuts de la FIPME', DocumentCategory::FoundingTexts, 2024, null],
            ['Règlement intérieur', DocumentCategory::FoundingTexts, 2024, null],
            ['Résolutions de l’assemblée générale du 10 juillet 2024', DocumentCategory::Assemblies, 2024, null],
            ['PV de constat de l’assemblée générale de juillet 2024', DocumentCategory::Assemblies, 2024, null],
            ['Rapport d’audit – exercice 2024', DocumentCategory::Audits, 2024, null],
            ['Rapport d’audit – exercice 2023', DocumentCategory::Audits, 2023, null],
            ['PV de l’assemblée générale – compulsoire, décembre 2023', DocumentCategory::Assemblies, 2023, null],
            ['Annexe fiscale 2023', DocumentCategory::Taxation, 2023, '2023/01/ANNEXE-FISCALE-2023-1-2.pdf'],
            ['Résolutions de l’assemblée générale élective du 28 juin 2022', DocumentCategory::Assemblies, 2022, null],
            ['PV de constat de l’assemblée générale de juin 2022', DocumentCategory::Assemblies, 2022, null],
        ];
    }
}

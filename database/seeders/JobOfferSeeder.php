<?php

namespace Database\Seeders;

use App\Models\JobOffer;
use Illuminate\Database\Seeder;

class JobOfferSeeder extends Seeder
{
    /**
     * Only fills an empty table: running it again never brings back what an administrator deleted.
     */
    public function run(): void
    {
        if (JobOffer::query()->exists()) {
            return;
        }

        foreach ($this->offers() as [$publishedOn, $organization, $title, $path]) {
            JobOffer::create(['title' => $title, 'organization' => $organization, 'published_on' => $publishedOn, 'path' => $path]);
        }
    }

    /**
     * @return list<array{string, string, string, string}>
     */
    private function offers(): array
    {
        return [
            ['2023-02-23', 'FIPME', 'Sélection d’un prestataire de formation aux métiers de la mécanique automobile (50 jeunes, District d’Abidjan)', '2023/02/Avis-a-manifestation-dinteret-Recrutement-dun-Prestataire-revu-GIZ-2.pdf'],
            ['2023-01-19', 'Raynal & Fadika RH', 'Directeur financier et comptable – établissement financier international', '2023/01/Raynal-Fadika-RH.docx'],
            ['2023-01-19', 'KPMG Côte d’Ivoire', 'Recrutement pour une société de conseil, construction et ingénierie', '2023/01/KPMG-Cote-dIvoire-recrute.docx'],
            ['2023-01-19', 'CI-HBS', 'Directeur des ressources humaines – secteur minier', '2023/01/CI-HBS-recrute.docx'],
            ['2023-01-19', 'CI-HBS', 'Comptable – secteur du BTP', '2023/01/CI-HBS-recrute-pour-une-entreprise.docx'],
            ['2023-01-17', 'MANSA', 'Rejoindre l’équipe des MANSA', '2023/01/Rejoignez-la-grande-equipe-des-MANSA.docx'],
            ['2023-01-17', 'Société de bourse', 'Profils banque d’investissement et marché de capitaux', '2023/01/Profils-en-banque-dinvestissement.docx'],
            ['2023-01-17', 'Phoenix Consulting Group SN', 'Comptable fiscaliste (H/F) – Dakar, Sénégal', '2023/01/PHOENIX-CONSULTING-GROUP-SN.docx'],
            ['2023-01-17', 'CAGRH', 'Directeur administratif et financier bilingue – projet IPP', '2023/01/CAGRH-recherche-pour-un-projet-IPP.docx'],
        ];
    }
}

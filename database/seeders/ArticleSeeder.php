<?php

namespace Database\Seeders;

use App\Enums\ArticleCategory;
use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Existing articles are left untouched, so the seeder never overwrites imported content.
     */
    public function run(): void
    {
        foreach ($this->articles() as [$publishedAt, $slug, $category, $title, $excerpt]) {
            Article::firstOrCreate(['slug' => $slug], [
                'title' => $title,
                'category' => $category,
                'excerpt' => $excerpt,
                'published_at' => $publishedAt.' 09:00:00',
            ]);
        }
    }

    /**
     * @return list<array{string, string, ArticleCategory, string, string}>
     */
    private function articles(): array
    {
        $federation = ArticleCategory::Federation;
        $policy = ArticleCategory::PublicPolicy;
        $partnership = ArticleCategory::Partnership;
        $training = ArticleCategory::Training;
        $international = ArticleCategory::International;
        $entrepreneurship = ArticleCategory::Entrepreneurship;

        return [
            ['2026-12-12', 'business-sommet-etats-unis-afrique-abidjan-2027', $international, 'Sommet des affaires États-Unis–Afrique : de l’île Maurice à Abidjan, le flambeau est désormais ivoirien', 'Le président de la FIPME a pris part à la 18e édition du sommet à l’île Maurice. Prochain rendez-vous : Abidjan, en octobre 2027.'],
            ['2026-11-30', 'fipme-lancement-pjgouv-2026-2030', $policy, 'La FIPME présente au lancement du Programme Jeunesse du Gouvernement 2026-2030', 'La fédération était à Abidjan pour le lancement du PJGouv, où les PME ont un rôle à jouer dans l’emploi des jeunes.'],
            ['2026-11-27', 'fipme-focus-pnd-2026-2030-infrastructures', $policy, 'Focus PND 2026-2030 : associer les PME aux grands projets de l’État', 'Le 24 novembre, une délégation de la FIPME a suivi la session consacrée aux grands chantiers d’infrastructures et aux opportunités pour les entreprises locales.'],
            ['2026-10-30', 'fipme-cgeci-academy-2026-cloture', $policy, 'CGECI Academy 2026 : la 14e édition appelle à renforcer le dialogue État-secteur privé', 'Capital humain et concertation publique-privée ont dominé la clôture de cette édition, à laquelle la FIPME était représentée par son président.'],
            ['2026-10-15', 'visite-ministre-ibrahim-kalil-konate-fipme-pme', $policy, 'Le ministre Ibrahim Kalil Konaté en visite de travail à la FIPME', 'Le ministre du Commerce, de l’Industrie et de l’Artisanat a échangé au siège avec les administrateurs et les présidents d’associations sur les attentes des PME.'],
            ['2026-07-24', 'jnppme-2026-fipme-lancement-preparatifs-champions-nationaux', $federation, 'JNPPME 2026 : la FIPME lance les préparatifs de la 12e édition', 'Comité d’organisation reconduit et cap fixé : la souveraineté économique et l’émergence de champions nationaux.'],
            ['2026-07-20', 'fipme-rendez-vous-gouvernement-pnd-2026-2030', $policy, 'Rendez-vous du Gouvernement : la FIPME au dialogue sur le PND 2026-2030', 'À la Primature, la première session de l’année a porté sur les orientations et les défis du nouveau Plan national de développement.'],
            ['2026-07-16', 'dr-kanigui-ouattara-fimec-2026-fipme-competences-pme', $training, 'FIMEC 2026 : la FIPME au carrefour des métiers et des compétences', 'Au Forum international des métiers et des compétences, la fédération a plaidé pour des formations mieux accordées aux besoins des PME.'],
            ['2026-07-10', 'dr-kanigui-ouattara-fipme-groupe-consultatif-pnd-2026-2030', $policy, 'Groupe consultatif sur le PND 2026-2030 : la FIPME parmi les acteurs mobilisés', 'La FIPME a participé à la deuxième journée des travaux consacrés au financement du Plan national de développement.'],
            ['2026-07-08', 'dr-kanigui-ouattara-fipme-etats-generaux-assurance-pme-afrique', $international, 'États généraux de l’Assurance : à Cotonou, la voix des PME africaines', 'Invité par la FANAF, le président de la FIPME y a coanimé un atelier sur une assurance multirisque à la portée des PME.'],
            ['2026-07-02', 'rarm-2026-fipme-pme-pnd-2026-2030', $entrepreneurship, 'RARM 2026 : la FIPME participe aux réflexions sur la gestion des risques', 'Les Rencontres africaines du Risk Management ont réuni à Abidjan les acteurs de la résilience économique du continent.'],
            ['2026-06-25', 'assemblee-generale-elective-fipme-kanigui-reconduit', $federation, 'Assemblée générale élective : les membres renouvellent leur confiance au Dr Kanigui Ouattara', 'Réunis à Abidjan le 25 juin 2026, les membres ont reconduit le président sortant à la tête de la fédération.'],
            ['2026-06-24', 'presentation-du-pnd-2026-2030-cgeci', $policy, 'Présentation du PND 2026-2030 : le secteur privé au cœur de la transformation économique', 'La CGECI a réuni les entreprises le 22 juin pour détailler le nouveau Plan national de développement.'],
            ['2026-06-17', 'ouverture-de-la-semaine-de-levaluation-de-la-banque-africaine-de-developpement-bad', $international, 'La FIPME à l’ouverture de la Semaine de l’évaluation de la BAD', 'Le président et le vice-président Augustin Dago Serikpa ont représenté la fédération à la cérémonie.'],
            ['2026-06-09', 'scoricad-fipme-revue-mi-parcours-ensea-developpement', $policy, 'SCORICAD : mesurer l’impact du développement en Côte d’Ivoire', 'À l’ENSEA, la revue à mi-parcours du programme a mis en avant l’apport des statistiques aux politiques publiques.'],
            ['2026-06-06', 'fipme-campagne-education-filles-femmes-gagnent', $entrepreneurship, 'Éducation des filles : la FIPME soutient la campagne nationale', 'La fédération s’est associée au lancement d’une campagne qui fait de l’éducation des filles un levier d’autonomie.'],
            ['2026-06-02', 'african-digital-week-2026-abidjan-technologies-emergentes', $entrepreneurship, 'La FIPME au lancement de la 6e édition de l’African Digital Week', 'Abidjan accueille une nouvelle édition du rendez-vous consacré aux technologies émergentes.'],
            ['2026-05-05', 'papartenariat-avec-l-etat-redinamiser-les-pme', $policy, 'Partenariat État-secteur privé : une nouvelle dynamique pour les PME', 'Reçue par le ministre Ibrahim Kalil Konaté, la FIPME ouvre une nouvelle étape de collaboration avec son ministère de tutelle.'],
            ['2026-05-04', 'assemblee-generale-extraordinaire-lundi-04-mai-2026', $federation, 'Assemblée générale extraordinaire du 4 mai 2026', 'Les membres de la fédération se sont réunis en session extraordinaire à Abidjan, au Vallon.'],
            ['2026-04-27', 'fipme-forum-italie-afrique-partenariat-economique', $international, 'Forum économique Italie–Afrique : la FIPME à Rome', 'Une délégation conduite par le président a rencontré des entreprises italiennes pour nouer de nouveaux partenariats.'],
            ['2026-04-20', 'mission-economique-guangzhou-fipme-pme-international', $international, 'Mission économique à Guangzhou : les PME ivoiriennes s’ouvrent à l’international', 'Une délégation conduite par Guillaume Koko a ouvert de nouvelles perspectives en Chine pour les PME ivoiriennes.'],
            ['2026-04-15', 'fipme-sanlam-allianz-formation-pme-cote-divoire', $training, 'FIPME – Sanlam Allianz : un programme de formation pour renforcer les PME', 'Compétitivité, structuration et résilience sont au programme de ce parcours lancé à Abidjan.'],
            ['2026-04-10', 'riafpi-2026-abidjan-investissements-pme-souverainete-alimentaire', $international, 'RIAFPI 2026 : investissements et PME au service de la souveraineté alimentaire', 'La 8e conférence du réseau francophone des agences de promotion des investissements s’est tenue à Abidjan.'],
            ['2026-04-03', 'ucesif-assinie-kanigui-ouattara-pme-partenariat', $international, 'UCESIF à Assinie : la FIPME défend le partenariat public-privé', 'Le président de la FIPME y a porté la cause des PME et consolidé les relations internationales de la fédération.'],
            ['2026-03-31', 'forum-ue-afrique-ouest-abidjan-2026', $international, 'Forum UE–Afrique de l’Ouest : Abidjan au cœur de l’intégration régionale', 'Le secteur privé s’est mobilisé autour des échanges entre l’Union européenne et la sous-région.'],
            ['2026-03-31', 'fipme-celebration-droits-femme-2026-entrepreneuriat-bien-etre', $entrepreneurship, 'Droits de la femme : le bien-être au cœur de la performance entrepreneuriale', 'Entrepreneures et partenaires se sont retrouvés à la forêt du Banco pour la 3e édition de cette célébration.'],
            ['2026-03-14', 'cooperation-ivoire-etats-unis-modernisation-filiere-agricole-pme', $international, 'Coopération ivoiro-américaine : moderniser la filière agricole', 'Les PME réunies autour de la FIPME s’engagent dans une coopération agricole renforcée avec les États-Unis.'],
            ['2026-03-05', 'remerciements-au-dr-aka-aouele-eugene', $federation, 'Remerciements au Dr Aka Aouélé Eugène', 'La fédération adresse ses remerciements au Dr Aka Aouélé Eugène.'],
            ['2026-02-10', 'formation-automobile-jeunes-projet-pfi-auto-cocody', $training, 'Partenariat GIZ-FIPME : 101 jeunes formés aux métiers de l’automobile', 'Le projet PFI-Auto s’est achevé à Cocody avec une forte insertion professionnelle des jeunes formés.'],
            ['2026-01-29', 'experts-comptables-fipme-matinale-2026-annexe-fiscale', $training, 'Experts-comptables et FIPME : une première matinale dédiée à l’annexe fiscale', 'L’Ordre des experts-comptables et la fédération ont décrypté les mesures fiscales qui concernent les PME.'],
            ['2026-01-15', 'annexe-fiscale-2026-fipme-pme-cote-ivoire', $training, 'Annexe fiscale 2026 : la FIPME éclaire les PME sur les nouvelles mesures', 'Une séance d’analyse menée avec le cabinet Mondon Conseil International pour anticiper les changements.'],
            ['2025-12-19', 'facture-normalisee-electronique-fne', $training, 'Facture normalisée électronique : la FIPME forme les PME', 'Une session organisée avec la Direction générale des impôts pour maîtriser le nouveau dispositif.'],
            ['2025-12-17', 'rencontre-economique-cote-divoire-turquie-2025', $international, 'La FIPME à la rencontre économique Côte d’Ivoire–Turquie', 'Le 16 décembre à Abidjan, la fédération a contribué aux échanges destinés à développer le commerce entre les deux pays.'],
            ['2025-12-15', 'bni-fipme-partenariat-strategique-pme-cote-divoire', $partnership, 'Convention BNI – FIPME : unir les forces pour soutenir les PME', 'Financement, digitalisation et accompagnement : les trois axes de l’accord signé à Abidjan.'],
            ['2025-12-11', 'formation-facture-normalisee-electronique-fne', $training, 'Sessions pratiques sur la facture normalisée électronique', 'Le siège de la FIPME a accueilli une formation pratique à la fiscalité numérique pour les opérateurs économiques.'],
            ['2025-12-05', 'pepites-2030-champions-economiques-fipme-cote-divoire', $entrepreneurship, 'Pépites 2030 : la Côte d’Ivoire révèle ses futurs champions économiques', 'Les lauréats de la première cohorte sont connus. La FIPME joue un rôle central dans ce programme.'],
            ['2025-12-01', 'fipme-inauguration-bureau-regional-bidc-abidjan', $international, 'Intégration régionale : la BIDC ouvre son premier bureau régional à Abidjan', 'La FIPME a assisté à l’inauguration, une étape pour le financement des entreprises de l’espace CEDEAO.'],
            ['2025-11-27', 'cole-talents-promotion-2025-fipme', $training, 'L’École des Talents célèbre sa promotion 2025', 'Le président de la FIPME a salué une nouvelle génération de techniciens, précieuse pour la compétitivité des PME.'],
            ['2025-11-19', 'fipme-faciga-2025-cooperation-cote-divoire-gabon', $international, 'FACIGA 2025 : un pont entre la Côte d’Ivoire et le Gabon', 'À Libreville, la fédération a participé à ce forum d’affaires pour ouvrir de nouveaux marchés aux PME.'],
            ['2025-11-15', 'unapae-sanlam-allianz-renforcement-protection-auto-ecoles', $partnership, 'Auto-écoles : l’UNAPAE-CI et Sanlam Allianz se rencontrent à la FIPME', 'Des solutions d’assurance adaptées ont été présentées aux professionnels du secteur.'],
            ['2025-11-06', 'mtn-cote-divoire-yello-pme-digitalisation-entreprises', $partnership, 'MTN Côte d’Ivoire lance Y’ello PME', 'Une offre numérique destinée aux petites et moyennes entreprises qui veulent accélérer leur transformation.'],
            ['2025-11-05', 'la-fipme-celebre-lexcellence-et-lengagement-de-ses-membres-decores', $federation, 'La FIPME célèbre ses membres décorés', 'Un hommage aux membres distingués pour leur excellence et leur engagement.'],
            ['2025-10-09', 'fipme-e-sante-innovation-cote-divoire', $entrepreneurship, 'La FIPME engagée pour une e-santé innovante', 'La fédération a pris part au lancement du concours CASES 2025, qui récompense les start-up de la santé numérique.'],
            ['2025-10-02', 'matinale-de-lexport-cap-sur-la-performance-logistique', $training, 'Matinale de l’Export : cap sur la performance logistique', 'Une rencontre consacrée à la logistique, enjeu clé pour les PME exportatrices.'],
            ['2025-09-18', 'communique-fipme-sur-le-projet-de-loi-politique-nationale-de-promotion-des-pme-et-des-eti', $policy, 'Projet de loi sur la promotion des PME et des ETI : le communiqué de la FIPME', 'La fédération accueille favorablement un texte qu’elle juge structurant pour l’écosystème entrepreneurial.'],
            ['2025-09-08', 'jnppme-2025-une-soiree-pour-remercier-les-sponsors', $partnership, 'JNPPME 2025 : une soirée pour remercier les sponsors', 'La FIPME a mis à l’honneur les partenaires de la 11e édition de ses journées nationales.'],
        ];
    }
}

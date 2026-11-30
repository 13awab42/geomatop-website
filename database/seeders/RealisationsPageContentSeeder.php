<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;

class RealisationsPageContentSeeder extends Seeder
{
    /**
     * Seeder pour les pages Réalisations
     * - realisations.blade.php (liste des réalisations)
     * - realisation-show.blade.php (détail d'une réalisation)
     */
    public function run(): void
    {
        $contents = [
            
            // ==========================================
            // RÉALISATIONS - SEO / META
            // ==========================================
            [
                'page_key' => 'realisations.meta_title',
                'section' => 'realisations_seo',
                'label' => 'Titre SEO',
                'value' => 'Nos Réalisations – Geomatop | Projets Géomatiques aux Comores',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'realisations.meta_description',
                'section' => 'realisations_seo',
                'label' => 'Description SEO',
                'value' => 'Découvrez nos projets réalisés avec rigueur, innovation et expertise technique en géomatique et topographie aux Comores.',
                'type' => 'textarea',
                'order' => 2,
            ],

            // ==========================================
            // RÉALISATIONS - HERO
            // ==========================================
            [
                'page_key' => 'realisations.breadcrumb.home',
                'section' => 'realisations_hero',
                'label' => 'Breadcrumb - Accueil',
                'value' => 'Accueil',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'realisations.breadcrumb.current',
                'section' => 'realisations_hero',
                'label' => 'Breadcrumb - Page actuelle',
                'value' => 'Réalisations',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'realisations.hero.badge',
                'section' => 'realisations_hero',
                'label' => 'Badge Hero',
                'value' => 'Portfolio & Références',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'realisations.hero.title',
                'section' => 'realisations_hero',
                'label' => 'Titre Hero (supporte HTML)',
                'value' => 'Nos <span class="gradient-text">réalisations</span>',
                'type' => 'textarea',
                'order' => 4,
            ],
            [
                'page_key' => 'realisations.hero.description',
                'section' => 'realisations_hero',
                'label' => 'Description Hero (supporte HTML)',
                'value' => 'Découvrez nos <strong>projets réalisés</strong> avec rigueur, innovation et expertise technique dans le domaine de la <strong>géomatique et de la topographie</strong>.',
                'type' => 'html',
                'order' => 5,
            ],
            [
                'page_key' => 'realisations.hero.cta_primary_text',
                'section' => 'realisations_hero',
                'label' => 'Texte bouton principal',
                'value' => 'Démarrer votre projet',
                'type' => 'text',
                'order' => 6,
            ],
            [
                'page_key' => 'realisations.hero.cta_primary_link',
                'section' => 'realisations_hero',
                'label' => 'Lien bouton principal',
                'value' => '/contact',
                'type' => 'text',
                'order' => 7,
            ],
            [
                'page_key' => 'realisations.hero.cta_secondary_text',
                'section' => 'realisations_hero',
                'label' => 'Texte bouton secondaire',
                'value' => 'Voir les projets',
                'type' => 'text',
                'order' => 8,
            ],
            
            // Hero - Stats
            [
                'page_key' => 'realisations.hero.stat1_number',
                'section' => 'realisations_hero',
                'label' => 'Stat 1 - Chiffre',
                'value' => '50+',
                'type' => 'text',
                'order' => 9,
            ],
            [
                'page_key' => 'realisations.hero.stat1_label',
                'section' => 'realisations_hero',
                'label' => 'Stat 1 - Label',
                'value' => 'Projets réalisés',
                'type' => 'text',
                'order' => 10,
            ],
            [
                'page_key' => 'realisations.hero.stat2_number',
                'section' => 'realisations_hero',
                'label' => 'Stat 2 - Chiffre',
                'value' => '100%',
                'type' => 'text',
                'order' => 11,
            ],
            [
                'page_key' => 'realisations.hero.stat2_label',
                'section' => 'realisations_hero',
                'label' => 'Stat 2 - Label',
                'value' => 'Satisfaction',
                'type' => 'text',
                'order' => 12,
            ],
            [
                'page_key' => 'realisations.hero.stat3_number',
                'section' => 'realisations_hero',
                'label' => 'Stat 3 - Chiffre',
                'value' => '10+',
                'type' => 'text',
                'order' => 13,
            ],
            [
                'page_key' => 'realisations.hero.stat3_label',
                'section' => 'realisations_hero',
                'label' => 'Stat 3 - Label',
                'value' => 'Ans d\'expérience',
                'type' => 'text',
                'order' => 14,
            ],
            
            // Hero - Image
            [
                'page_key' => 'realisations.hero.image_alt',
                'section' => 'realisations_hero',
                'label' => 'Texte alternatif image',
                'value' => 'Réalisations géomatiques Geomatop',
                'type' => 'text',
                'order' => 15,
            ],
            [
                'page_key' => 'realisations.hero.badge_title',
                'section' => 'realisations_hero',
                'label' => 'Badge flottant - Titre',
                'value' => 'Excellence',
                'type' => 'text',
                'order' => 16,
            ],
            [
                'page_key' => 'realisations.hero.badge_subtitle',
                'section' => 'realisations_hero',
                'label' => 'Badge flottant - Sous-titre',
                'value' => 'Projets d\'envergure',
                'type' => 'text',
                'order' => 17,
            ],
            // Hero - Image
[
    'page_key' => 'realisations.hero.image',
    'section' => 'realisations_hero',
    'label' => 'Image Hero (Upload)',
    'value' => null,
    'type' => 'media', // 👈 Type MEDIA pour upload
    'order' => 14,
],
[
    'page_key' => 'realisations.hero.image_url',
    'section' => 'realisations_hero',
    'label' => 'Image Hero (URL externe)',
    'value' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=800', // 👈 Image de portfolio/projets
    'type' => 'text',
    'order' => 15,
],
[
    'page_key' => 'realisations.hero.image_alt',
    'section' => 'realisations_hero',
    'label' => 'Texte alternatif image',
    'value' => 'Réalisations géomatiques Geomatop',
    'type' => 'text',
    'order' => 16, // 👈 Ordre ajusté
],
// ... suite (badge_title, etc. - ajustez les orders à 17, 18...)

            // ==========================================
            // RÉALISATIONS - LISTE
            // ==========================================
            [
                'page_key' => 'realisations.list.title',
                'section' => 'realisations_list',
                'label' => 'Titre section liste',
                'value' => 'Portfolio de nos projets',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'realisations.list.description',
                'section' => 'realisations_list',
                'label' => 'Description section liste',
                'value' => 'Des projets variés et d\'envergure qui témoignent de notre expertise en géomatique',
                'type' => 'textarea',
                'order' => 2,
            ],
            [
                'page_key' => 'realisations.card.badge',
                'section' => 'realisations_list',
                'label' => 'Badge des cards',
                'value' => 'Projet réalisé',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'realisations.card.cta_text',
                'section' => 'realisations_list',
                'label' => 'Texte CTA des cards',
                'value' => 'Voir le projet',
                'type' => 'text',
                'order' => 4,
            ],
            
            // État vide
            [
                'page_key' => 'realisations.empty.title',
                'section' => 'realisations_list',
                'label' => 'Titre état vide',
                'value' => 'Aucun projet disponible',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'realisations.empty.description',
                'section' => 'realisations_list',
                'label' => 'Description état vide',
                'value' => 'Nos réalisations seront bientôt disponibles.',
                'type' => 'text',
                'order' => 6,
            ],

            // ==========================================
            // RÉALISATIONS - CATÉGORIES/FILTRES
            // ==========================================
            [
                'page_key' => 'realisations.filters.title',
                'section' => 'realisations_filters',
                'label' => 'Titre section filtres',
                'value' => 'Filtrer par type de projet',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'realisations.filters.all_text',
                'section' => 'realisations_filters',
                'label' => 'Texte "Tous"',
                'value' => 'Tous les projets',
                'type' => 'text',
                'order' => 2,
            ],

            // ==========================================
            // RÉALISATIONS - CTA
            // ==========================================
            [
                'page_key' => 'realisations.cta.title',
                'section' => 'realisations_cta',
                'label' => 'Titre CTA',
                'value' => 'Vous avez un projet en tête ?',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'realisations.cta.description',
                'section' => 'realisations_cta',
                'label' => 'Description CTA',
                'value' => 'Transformons ensemble vos idées en réalisations concrètes avec notre expertise géomatique.',
                'type' => 'textarea',
                'order' => 2,
            ],
            [
                'page_key' => 'realisations.cta.primary_text',
                'section' => 'realisations_cta',
                'label' => 'Texte bouton principal',
                'value' => 'Démarrer un projet',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'realisations.cta.primary_link',
                'section' => 'realisations_cta',
                'label' => 'Lien bouton principal',
                'value' => '/contact',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'realisations.cta.secondary_text',
                'section' => 'realisations_cta',
                'label' => 'Texte bouton secondaire',
                'value' => 'Nos services',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'realisations.cta.secondary_link',
                'section' => 'realisations_cta',
                'label' => 'Lien bouton secondaire',
                'value' => '/services',
                'type' => 'text',
                'order' => 6,
            ],

            // ==========================================
            // REALISATION SHOW - HERO
            // ==========================================
            [
                'page_key' => 'realisation_show.breadcrumb.home',
                'section' => 'realisation_show_hero',
                'label' => 'Breadcrumb - Accueil',
                'value' => 'Accueil',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'realisation_show.breadcrumb.realisations',
                'section' => 'realisation_show_hero',
                'label' => 'Breadcrumb - Réalisations',
                'value' => 'Réalisations',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'realisation_show.hero.badge',
                'section' => 'realisation_show_hero',
                'label' => 'Badge Hero',
                'value' => 'Projet réalisé',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'realisation_show.hero.date_label',
                'section' => 'realisation_show_hero',
                'label' => 'Label date de réalisation',
                'value' => 'Réalisation',
                'type' => 'text',
                'order' => 4,
            ],

            // ==========================================
            // REALISATION SHOW - INFOS
            // ==========================================
            [
                'page_key' => 'realisation_show.info.client_label',
                'section' => 'realisation_show_info',
                'label' => 'Label Client',
                'value' => 'Client',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'realisation_show.info.date_label',
                'section' => 'realisation_show_info',
                'label' => 'Label Date',
                'value' => 'Date de réalisation',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'realisation_show.info.location_label',
                'section' => 'realisation_show_info',
                'label' => 'Label Localisation',
                'value' => 'Localisation',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'realisation_show.info.duration_label',
                'section' => 'realisation_show_info',
                'label' => 'Label Durée',
                'value' => 'Durée du projet',
                'type' => 'text',
                'order' => 4,
            ],

            // ==========================================
            // REALISATION SHOW - CONTENU
            // ==========================================
            [
                'page_key' => 'realisation_show.content.description_title',
                'section' => 'realisation_show_content',
                'label' => 'Titre section description',
                'value' => 'À propos du projet',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'realisation_show.content.gallery_title',
                'section' => 'realisation_show_content',
                'label' => 'Titre section galerie',
                'value' => 'Galerie du projet',
                'type' => 'text',
                'order' => 2,
            ],

            // ==========================================
            // REALISATION SHOW - CARACTÉRISTIQUES
            // ==========================================
            [
                'page_key' => 'realisation_show.features.title',
                'section' => 'realisation_show_features',
                'label' => 'Titre section caractéristiques',
                'value' => 'Caractéristiques du projet',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'realisation_show.features.description',
                'section' => 'realisation_show_features',
                'label' => 'Description caractéristiques',
                'value' => 'Points clés et technologies utilisées',
                'type' => 'textarea',
                'order' => 2,
            ],

            // ==========================================
            // REALISATION SHOW - RÉSULTATS
            // ==========================================
            [
                'page_key' => 'realisation_show.results.title',
                'section' => 'realisation_show_results',
                'label' => 'Titre section résultats',
                'value' => 'Résultats obtenus',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'realisation_show.results.description',
                'section' => 'realisation_show_results',
                'label' => 'Description résultats',
                'value' => 'Les bénéfices concrets de ce projet',
                'type' => 'textarea',
                'order' => 2,
            ],

            // ==========================================
            // REALISATION SHOW - CTA
            // ==========================================
            [
                'page_key' => 'realisation_show.cta.title',
                'section' => 'realisation_show_cta',
                'label' => 'Titre CTA',
                'value' => 'Un projet similaire ?',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'realisation_show.cta.description',
                'section' => 'realisation_show_cta',
                'label' => 'Description CTA',
                'value' => 'Parlons de vos besoins et construisons ensemble une solution sur mesure avec notre expertise géomatique.',
                'type' => 'textarea',
                'order' => 2,
            ],
            [
                'page_key' => 'realisation_show.cta.primary_text',
                'section' => 'realisation_show_cta',
                'label' => 'Texte bouton principal',
                'value' => 'Nous contacter',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'realisation_show.cta.primary_link',
                'section' => 'realisation_show_cta',
                'label' => 'Lien bouton principal',
                'value' => '/contact',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'realisation_show.cta.secondary_text',
                'section' => 'realisation_show_cta',
                'label' => 'Texte bouton secondaire',
                'value' => 'Voir toutes les réalisations',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'realisation_show.cta.reassurance',
                'section' => 'realisation_show_cta',
                'label' => 'Texte de réassurance',
                'value' => '✨ Consultation gratuite • 🎯 Solutions sur mesure • 🏆 Expertise reconnue',
                'type' => 'textarea',
                'order' => 6,
            ],

            // ==========================================
            // REALISATION SHOW - PROJETS SIMILAIRES
            // ==========================================
            [
                'page_key' => 'realisation_show.related.title',
                'section' => 'realisation_show_related',
                'label' => 'Titre section projets similaires',
                'value' => 'Projets similaires',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'realisation_show.related.description',
                'section' => 'realisation_show_related',
                'label' => 'Description projets similaires',
                'value' => 'Découvrez d\'autres réalisations dans le même domaine',
                'type' => 'textarea',
                'order' => 2,
            ],
            [
                'page_key' => 'realisation_show.related.view_all_text',
                'section' => 'realisation_show_related',
                'label' => 'Texte "Voir toutes les réalisations"',
                'value' => 'Voir toutes les réalisations',
                'type' => 'text',
                'order' => 3,
            ],
        ];

        foreach ($contents as $content) {
            PageContent::updateOrCreate(
                ['page_key' => $content['page_key']],
                $content
            );
        }

        $this->command->info('✅ Pages Réalisations : ' . count($contents) . ' contenus créés/mis à jour avec succès !');
    }
}

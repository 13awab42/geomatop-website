<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;

class ServicesPageContentSeeder extends Seeder
{
    /**
     * Seeder pour les pages Services
     * - services.blade.php (liste des services)
     * - service-show.blade.php (détail d'un service)
     */
    public function run(): void
    {
        $contents = [
            
            // ==========================================
            // SERVICES - SEO / META
            // ==========================================
            [
                'page_key' => 'services.meta_title',
                'section' => 'services_seo',
                'label' => 'Titre SEO',
                'value' => 'Nos Services – Geomatop | Solutions Géospatiales aux Comores',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'services.meta_description',
                'section' => 'services_seo',
                'label' => 'Description SEO',
                'value' => 'Découvrez nos services professionnels en géomatique, SIG, cartographie et analyse spatiale. Expertise reconnue aux Comores.',
                'type' => 'textarea',
                'order' => 2,
            ],

            // ==========================================
            // SERVICES - HERO
            // ==========================================
            [
                'page_key' => 'services.breadcrumb.home',
                'section' => 'services_hero',
                'label' => 'Breadcrumb - Accueil',
                'value' => 'Accueil',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'services.breadcrumb.current',
                'section' => 'services_hero',
                'label' => 'Breadcrumb - Page actuelle',
                'value' => 'Services',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'services.hero.badge',
                'section' => 'services_hero',
                'label' => 'Badge Hero',
                'value' => 'Excellence & Innovation',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'services.hero.title',
                'section' => 'services_hero',
                'label' => 'Titre Hero (supporte HTML)',
                'value' => 'Nos services en <span class="gradient-text">géomatique</span>',
                'type' => 'textarea',
                'order' => 4,
            ],
            [
                'page_key' => 'services.hero.description',
                'section' => 'services_hero',
                'label' => 'Description Hero (supporte HTML)',
                'value' => 'Des solutions géospatiales <strong>sur mesure</strong> pour analyser, comprendre et valoriser vos territoires avec une <strong>précision millimétrique</strong>.',
                'type' => 'html',
                'order' => 5,
            ],
            [
                'page_key' => 'services.hero.cta_primary_text',
                'section' => 'services_hero',
                'label' => 'Texte bouton principal',
                'value' => 'Discuter de votre projet',
                'type' => 'text',
                'order' => 6,
            ],
            [
                'page_key' => 'services.hero.cta_primary_link',
                'section' => 'services_hero',
                'label' => 'Lien bouton principal',
                'value' => '/contact',
                'type' => 'text',
                'order' => 7,
            ],
            [
                'page_key' => 'services.hero.cta_secondary_text',
                'section' => 'services_hero',
                'label' => 'Texte bouton secondaire',
                'value' => 'Voir nos services',
                'type' => 'text',
                'order' => 8,
            ],
            
            // Hero - Stats
            [
                'page_key' => 'services.hero.stat1_number',
                'section' => 'services_hero',
                'label' => 'Stat 1 - Chiffre',
                'value' => '6+',
                'type' => 'text',
                'order' => 9,
            ],
            [
                'page_key' => 'services.hero.stat1_label',
                'section' => 'services_hero',
                'label' => 'Stat 1 - Label',
                'value' => 'Services',
                'type' => 'text',
                'order' => 10,
            ],
            [
                'page_key' => 'services.hero.stat2_number',
                'section' => 'services_hero',
                'label' => 'Stat 2 - Chiffre',
                'value' => '100%',
                'type' => 'text',
                'order' => 11,
            ],
            [
                'page_key' => 'services.hero.stat2_label',
                'section' => 'services_hero',
                'label' => 'Stat 2 - Label',
                'value' => 'Sur mesure',
                'type' => 'text',
                'order' => 12,
            ],
            [
                'page_key' => 'services.hero.stat3_number',
                'section' => 'services_hero',
                'label' => 'Stat 3 - Chiffre',
                'value' => '24/7',
                'type' => 'text',
                'order' => 13,
            ],
            [
                'page_key' => 'services.hero.stat3_label',
                'section' => 'services_hero',
                'label' => 'Stat 3 - Label',
                'value' => 'Support',
                'type' => 'text',
                'order' => 14,
            ],
            
            // Hero - Image
            [
                'page_key' => 'services.hero.image_alt',
                'section' => 'services_hero',
                'label' => 'Texte alternatif image',
                'value' => 'Services géomatiques Geomatop',
                'type' => 'text',
                'order' => 15,
            ],
            [
                'page_key' => 'services.hero.badge_title',
                'section' => 'services_hero',
                'label' => 'Badge flottant - Titre',
                'value' => 'Certifié',
                'type' => 'text',
                'order' => 16,
            ],
            [
                'page_key' => 'services.hero.badge_subtitle',
                'section' => 'services_hero',
                'label' => 'Badge flottant - Sous-titre',
                'value' => 'Expertise reconnue',
                'type' => 'text',
                'order' => 17,
            ],
            // Hero - Image
[
    'page_key' => 'services.hero.image',
    'section' => 'services_hero',
    'label' => 'Image Hero (Upload)',
    'value' => null,
    'type' => 'media', // 👈 Type MEDIA pour upload
    'order' => 14,
],
[
    'page_key' => 'services.hero.image_url',
    'section' => 'services_hero',
    'label' => 'Image Hero (URL externe)',
    'value' => 'https://images.unsplash.com/photo-1524661135-423995f22d0b?w=800', // 👈 Image de cartographie/géomatique
    'type' => 'text',
    'order' => 15,
],
[
    'page_key' => 'services.hero.image_alt',
    'section' => 'services_hero',
    'label' => 'Texte alternatif image',
    'value' => 'Services géomatiques Geomatop',
    'type' => 'text',
    'order' => 16, // 👈 Ordre ajusté
],
// ... suite (badge_title, etc.)

            // ==========================================
            // SERVICES - LISTE
            // ==========================================
            [
                'page_key' => 'services.list.title',
                'section' => 'services_list',
                'label' => 'Titre section liste',
                'value' => 'Notre expertise à votre service',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'services.list.description',
                'section' => 'services_list',
                'label' => 'Description section liste',
                'value' => 'Solutions professionnelles adaptées à vos besoins spécifiques en géomatique et analyse territoriale',
                'type' => 'textarea',
                'order' => 2,
            ],
            [
                'page_key' => 'services.card.badge',
                'section' => 'services_list',
                'label' => 'Badge des cards',
                'value' => 'Service professionnel',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'services.card.cta_text',
                'section' => 'services_list',
                'label' => 'Texte CTA des cards',
                'value' => 'En savoir plus',
                'type' => 'text',
                'order' => 4,
            ],
            
            // État vide
            [
                'page_key' => 'services.empty.title',
                'section' => 'services_list',
                'label' => 'Titre état vide',
                'value' => 'Aucun service disponible',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'services.empty.description',
                'section' => 'services_list',
                'label' => 'Description état vide',
                'value' => 'Nos services seront bientôt disponibles.',
                'type' => 'text',
                'order' => 6,
            ],

            // ==========================================
            // SERVICES - PROCESSUS
            // ==========================================
            [
                'page_key' => 'services.process.title',
                'section' => 'services_process',
                'label' => 'Titre section processus',
                'value' => 'Notre processus de travail',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'services.process.description',
                'section' => 'services_process',
                'label' => 'Description processus',
                'value' => 'Une méthodologie éprouvée pour garantir la réussite de vos projets',
                'type' => 'textarea',
                'order' => 2,
            ],
            
            // Étape 1
            [
                'page_key' => 'services.process.step1_title',
                'section' => 'services_process',
                'label' => 'Étape 1 - Titre',
                'value' => 'Analyse',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'services.process.step1_description',
                'section' => 'services_process',
                'label' => 'Étape 1 - Description',
                'value' => 'Étude approfondie de vos besoins',
                'type' => 'text',
                'order' => 4,
            ],
            
            // Étape 2
            [
                'page_key' => 'services.process.step2_title',
                'section' => 'services_process',
                'label' => 'Étape 2 - Titre',
                'value' => 'Planification',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'services.process.step2_description',
                'section' => 'services_process',
                'label' => 'Étape 2 - Description',
                'value' => 'Stratégie et méthodologie',
                'type' => 'text',
                'order' => 6,
            ],
            
            // Étape 3
            [
                'page_key' => 'services.process.step3_title',
                'section' => 'services_process',
                'label' => 'Étape 3 - Titre',
                'value' => 'Exécution',
                'type' => 'text',
                'order' => 7,
            ],
            [
                'page_key' => 'services.process.step3_description',
                'section' => 'services_process',
                'label' => 'Étape 3 - Description',
                'value' => 'Réalisation avec expertise',
                'type' => 'text',
                'order' => 8,
            ],
            
            // Étape 4
            [
                'page_key' => 'services.process.step4_title',
                'section' => 'services_process',
                'label' => 'Étape 4 - Titre',
                'value' => 'Livraison',
                'type' => 'text',
                'order' => 9,
            ],
            [
                'page_key' => 'services.process.step4_description',
                'section' => 'services_process',
                'label' => 'Étape 4 - Description',
                'value' => 'Support et suivi continu',
                'type' => 'text',
                'order' => 10,
            ],

            // ==========================================
            // SERVICES - CTA
            // ==========================================
            [
                'page_key' => 'services.cta.title',
                'section' => 'services_cta',
                'label' => 'Titre CTA',
                'value' => 'Prêt à démarrer votre projet ?',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'services.cta.description',
                'section' => 'services_cta',
                'label' => 'Description CTA',
                'value' => 'Discutons de vos besoins en géomatique et trouvons ensemble la solution idéale pour votre territoire.',
                'type' => 'textarea',
                'order' => 2,
            ],
            [
                'page_key' => 'services.cta.primary_text',
                'section' => 'services_cta',
                'label' => 'Texte bouton principal',
                'value' => 'Demander un devis gratuit',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'services.cta.primary_link',
                'section' => 'services_cta',
                'label' => 'Lien bouton principal',
                'value' => '/contact',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'services.cta.secondary_text',
                'section' => 'services_cta',
                'label' => 'Texte bouton secondaire',
                'value' => 'Appelez-nous',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'services.cta.phone',
                'section' => 'services_cta',
                'label' => 'Numéro de téléphone',
                'value' => '+2693412345',
                'type' => 'text',
                'order' => 6,
            ],

            // ==========================================
            // SERVICE SHOW - HERO
            // ==========================================
            [
                'page_key' => 'service_show.breadcrumb.home',
                'section' => 'service_show_hero',
                'label' => 'Breadcrumb - Accueil',
                'value' => 'Accueil',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'service_show.breadcrumb.services',
                'section' => 'service_show_hero',
                'label' => 'Breadcrumb - Services',
                'value' => 'Services',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'service_show.hero.badge',
                'section' => 'service_show_hero',
                'label' => 'Badge Hero',
                'value' => 'Service professionnel',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'service_show.hero.cta_primary_text',
                'section' => 'service_show_hero',
                'label' => 'Texte bouton principal',
                'value' => 'Demander un devis',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'service_show.hero.cta_primary_link',
                'section' => 'service_show_hero',
                'label' => 'Lien bouton principal',
                'value' => '/contact',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'service_show.hero.cta_secondary_text',
                'section' => 'service_show_hero',
                'label' => 'Texte bouton secondaire',
                'value' => 'Tous les services',
                'type' => 'text',
                'order' => 6,
            ],
            
            // Stats
            [
                'page_key' => 'service_show.hero.stat1_number',
                'section' => 'service_show_hero',
                'label' => 'Stat 1 - Chiffre',
                'value' => '100%',
                'type' => 'text',
                'order' => 7,
            ],
            [
                'page_key' => 'service_show.hero.stat1_label',
                'section' => 'service_show_hero',
                'label' => 'Stat 1 - Label',
                'value' => 'Sur mesure',
                'type' => 'text',
                'order' => 8,
            ],
            [
                'page_key' => 'service_show.hero.stat2_number',
                'section' => 'service_show_hero',
                'label' => 'Stat 2 - Chiffre',
                'value' => '24h',
                'type' => 'text',
                'order' => 9,
            ],
            [
                'page_key' => 'service_show.hero.stat2_label',
                'section' => 'service_show_hero',
                'label' => 'Stat 2 - Label',
                'value' => 'Réponse',
                'type' => 'text',
                'order' => 10,
            ],
            [
                'page_key' => 'service_show.hero.stat3_number',
                'section' => 'service_show_hero',
                'label' => 'Stat 3 - Chiffre',
                'value' => 'Expert',
                'type' => 'text',
                'order' => 11,
            ],
            [
                'page_key' => 'service_show.hero.stat3_label',
                'section' => 'service_show_hero',
                'label' => 'Stat 3 - Label',
                'value' => 'Certifié',
                'type' => 'text',
                'order' => 12,
            ],
            
            // Badge
            [
                'page_key' => 'service_show.hero.badge_title',
                'section' => 'service_show_hero',
                'label' => 'Badge flottant - Titre',
                'value' => 'Qualité',
                'type' => 'text',
                'order' => 13,
            ],
            [
                'page_key' => 'service_show.hero.badge_subtitle',
                'section' => 'service_show_hero',
                'label' => 'Badge flottant - Sous-titre',
                'value' => 'Garantie',
                'type' => 'text',
                'order' => 14,
            ],

            // ==========================================
            // SERVICE SHOW - CONTENU
            // ==========================================
            [
                'page_key' => 'service_show.content.title',
                'section' => 'service_show_content',
                'label' => 'Titre section contenu',
                'value' => 'Description détaillée',
                'type' => 'text',
                'order' => 1,
            ],

            // ==========================================
            // SERVICE SHOW - AVANTAGES
            // ==========================================
            [
                'page_key' => 'service_show.advantages.title',
                'section' => 'service_show_advantages',
                'label' => 'Titre section avantages',
                'value' => 'Pourquoi choisir ce service ?',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'service_show.advantages.description',
                'section' => 'service_show_advantages',
                'label' => 'Description avantages',
                'value' => 'Des avantages concrets pour votre projet',
                'type' => 'textarea',
                'order' => 2,
            ],
            
            // Avantage 1
            [
                'page_key' => 'service_show.advantages.advantage1.title',
                'section' => 'service_show_advantages',
                'label' => 'Avantage 1 - Titre',
                'value' => 'Rapidité d\'exécution',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'service_show.advantages.advantage1.description',
                'section' => 'service_show_advantages',
                'label' => 'Avantage 1 - Description',
                'value' => 'Délais optimisés grâce à notre expertise et nos équipements de pointe.',
                'type' => 'textarea',
                'order' => 4,
            ],
            
            // Avantage 2
            [
                'page_key' => 'service_show.advantages.advantage2.title',
                'section' => 'service_show_advantages',
                'label' => 'Avantage 2 - Titre',
                'value' => 'Précision maximale',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'service_show.advantages.advantage2.description',
                'section' => 'service_show_advantages',
                'label' => 'Avantage 2 - Description',
                'value' => 'Technologies GPS/GNSS RTK et méthodologies rigoureuses pour des résultats fiables.',
                'type' => 'textarea',
                'order' => 6,
            ],
            
            // Avantage 3
            [
                'page_key' => 'service_show.advantages.advantage3.title',
                'section' => 'service_show_advantages',
                'label' => 'Avantage 3 - Titre',
                'value' => 'Support continu',
                'type' => 'text',
                'order' => 7,
            ],
            [
                'page_key' => 'service_show.advantages.advantage3.description',
                'section' => 'service_show_advantages',
                'label' => 'Avantage 3 - Description',
                'value' => 'Accompagnement personnalisé et assistance technique durant tout le projet.',
                'type' => 'textarea',
                'order' => 8,
            ],

            // ==========================================
            // SERVICE SHOW - CTA
            // ==========================================
            [
                'page_key' => 'service_show.cta.title',
                'section' => 'service_show_cta',
                'label' => 'Titre CTA',
                'value' => 'Intéressé par ce service ?',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'service_show.cta.description',
                'section' => 'service_show_cta',
                'label' => 'Description CTA',
                'value' => 'Discutons de votre projet et obtenez un devis personnalisé sous 24h',
                'type' => 'textarea',
                'order' => 2,
            ],
            [
                'page_key' => 'service_show.cta.primary_text',
                'section' => 'service_show_cta',
                'label' => 'Texte bouton principal',
                'value' => 'Demander un devis gratuit',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'service_show.cta.primary_link',
                'section' => 'service_show_cta',
                'label' => 'Lien bouton principal',
                'value' => '/contact',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'service_show.cta.secondary_text',
                'section' => 'service_show_cta',
                'label' => 'Texte bouton secondaire',
                'value' => 'Appelez-nous',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'service_show.cta.phone',
                'section' => 'service_show_cta',
                'label' => 'Numéro de téléphone',
                'value' => '+2693412345',
                'type' => 'text',
                'order' => 6,
            ],
            [
                'page_key' => 'service_show.cta.reassurance',
                'section' => 'service_show_cta',
                'label' => 'Texte de réassurance',
                'value' => '🔒 Vos données sont sécurisées • ⚡ Réponse garantie sous 24h • ✨ Devis gratuit et sans engagement',
                'type' => 'textarea',
                'order' => 7,
            ],
        ];

        foreach ($contents as $content) {
            PageContent::updateOrCreate(
                ['page_key' => $content['page_key']],
                $content
            );
        }

        $this->command->info('✅ Pages Services : ' . count($contents) . ' contenus créés/mis à jour avec succès !');
    }
}

<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;

class HomePageContentSeeder extends Seeder
{
    /**
     * Seeder pour la page d'accueil (Home)
     * Tous les contenus sont 100% modifiables depuis l'admin
     */
    public function run(): void
    {
        $contents = [
            
            // ==========================================
            // SEO / META
            // ==========================================
            [
                'page_key' => 'home.meta_title',
                'section' => 'home_seo',
                'label' => 'Titre SEO',
                'value' => 'Accueil – Geomatop | Expert en Géomatique aux Comores',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'home.meta_description',
                'section' => 'home_seo',
                'label' => 'Description SEO',
                'value' => 'Experts en cartographie, SIG et analyse spatiale aux Comores. Solutions professionnelles pour vos projets géospatiaux.',
                'type' => 'textarea',
                'order' => 2,
            ],

            // ==========================================
            // HERO - SECTION PRINCIPALE
            // ==========================================
            [
                'page_key' => 'home.hero.badge',
                'section' => 'home_hero',
                'label' => 'Badge Hero',
                'value' => 'Géomatique & SIG aux Comores',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'home.hero.title',
                'section' => 'home_hero',
                'label' => 'Titre principal (supporte HTML)',
                'value' => 'Solutions professionnelles en <span class="gradient-text">Topographie</span> et analyse spatiale',
                'type' => 'textarea',
                'order' => 2,
            ],
            [
                'page_key' => 'home.hero.description',
                'section' => 'home_hero',
                'label' => 'Description (supporte HTML)',
                'value' => '<strong>Geomatop</strong> accompagne les institutions publiques, entreprises et projets de développement dans la collecte, l\'analyse et la visualisation de <strong>données géospatiales</strong> aux Comores.',
                'type' => 'html',
                'order' => 3,
            ],
            
            // Hero - CTAs
            [
                'page_key' => 'home.hero.cta_primary_text',
                'section' => 'home_hero',
                'label' => 'Texte bouton principal',
                'value' => 'Nous contacter',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'home.hero.cta_primary_link',
                'section' => 'home_hero',
                'label' => 'Lien bouton principal',
                'value' => '/contact',
                'type' => 'text',
                'order' => 5,
            ],
            // Hero - Image et badge flottant
[
    'page_key' => 'home.hero.image',
    'section' => 'home_hero',
    'label' => 'Image Hero (Upload)',
    'value' => null,
    'type' => 'media', // 👈 Type MEDIA pour upload de fichier
    'order' => 14,
],
[
    'page_key' => 'home.hero.image_url',
    'section' => 'home_hero',
    'label' => 'Image Hero (URL externe)',
    'value' => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?w=800',
    'type' => 'text', // 👈 Type TEXT pour une URL
    'order' => 15,
],
[
    'page_key' => 'home.hero.image_alt',
    'section' => 'home_hero',
    'label' => 'Texte alternatif image',
    'value' => 'Geomatop - Expert en géomatique',
    'type' => 'text',
    'order' => 16, // 👈 Ajustez l'ordre
],
// ... reste du code (badge_title, etc.)
            
            
            
            [
                'page_key' => 'home.hero.cta_secondary_text',
                'section' => 'home_hero',
                'label' => 'Texte bouton secondaire',
                'value' => 'Nos services',
                'type' => 'text',
                'order' => 6,
            ],
            [
                'page_key' => 'home.hero.cta_secondary_link',
                'section' => 'home_hero',
                'label' => 'Lien bouton secondaire',
                'value' => '/services',
                'type' => 'text',
                'order' => 7,
            ],
            
            // Hero - Statistiques rapides
            [
                'page_key' => 'home.hero.stat1_number',
                'section' => 'home_hero',
                'label' => 'Stat 1 - Chiffre',
                'value' => '10+',
                'type' => 'text',
                'order' => 8,
            ],
            [
                'page_key' => 'home.hero.stat1_label',
                'section' => 'home_hero',
                'label' => 'Stat 1 - Label',
                'value' => 'Projets',
                'type' => 'text',
                'order' => 9,
            ],
            [
                'page_key' => 'home.hero.stat2_number',
                'section' => 'home_hero',
                'label' => 'Stat 2 - Chiffre',
                'value' => '5+',
                'type' => 'text',
                'order' => 10,
            ],
            [
                'page_key' => 'home.hero.stat2_label',
                'section' => 'home_hero',
                'label' => 'Stat 2 - Label',
                'value' => 'Années',
                'type' => 'text',
                'order' => 11,
            ],
            [
                'page_key' => 'home.hero.stat3_number',
                'section' => 'home_hero',
                'label' => 'Stat 3 - Chiffre',
                'value' => '100%',
                'type' => 'text',
                'order' => 12,
            ],
            [
                'page_key' => 'home.hero.stat3_label',
                'section' => 'home_hero',
                'label' => 'Stat 3 - Label',
                'value' => 'Précision',
                'type' => 'text',
                'order' => 13,
            ],
            
            // Hero - Image et badge flottant
            [
                'page_key' => 'home.hero.image_alt',
                'section' => 'home_hero',
                'label' => 'Texte alternatif image',
                'value' => 'Geomatop - Expert en géomatique',
                'type' => 'text',
                'order' => 14,
            ],
            [
                'page_key' => 'home.hero.badge_title',
                'section' => 'home_hero',
                'label' => 'Badge flottant - Titre',
                'value' => 'Expertise reconnue',
                'type' => 'text',
                'order' => 15,
            ],
            [
                'page_key' => 'home.hero.badge_subtitle',
                'section' => 'home_hero',
                'label' => 'Badge flottant - Sous-titre',
                'value' => 'Cartographie & SIG',
                'type' => 'text',
                'order' => 16,
            ],

            // ==========================================
            // SERVICES - SECTION
            // ==========================================
            [
                'page_key' => 'home.services.title',
                'section' => 'home_services',
                'label' => 'Titre section services',
                'value' => 'Nos expertises',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'home.services.description',
                'section' => 'home_services',
                'label' => 'Description services',
                'value' => 'Une maîtrise complète de la chaîne géospatiale, de la donnée brute à l\'aide à la décision.',
                'type' => 'textarea',
                'order' => 2,
            ],

            // Service 1 - Cartographie SIG
            [
                'page_key' => 'home.services.service1.title',
                'section' => 'home_services',
                'label' => 'Service 1 - Titre',
                'value' => 'Cartographie SIG',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'home.services.service1.description',
                'section' => 'home_services',
                'label' => 'Service 1 - Description',
                'value' => 'Conception de cartes thématiques, interactives et analytiques adaptées aux besoins institutionnels et opérationnels.',
                'type' => 'textarea',
                'order' => 4,
            ],
            [
                'page_key' => 'home.services.service1.link',
                'section' => 'home_services',
                'label' => 'Service 1 - Lien',
                'value' => '/services',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'home.services.service1.link_text',
                'section' => 'home_services',
                'label' => 'Service 1 - Texte du lien',
                'value' => 'En savoir plus',
                'type' => 'text',
                'order' => 6,
            ],

            // Service 2 - Analyse spatiale
            [
                'page_key' => 'home.services.service2.title',
                'section' => 'home_services',
                'label' => 'Service 2 - Titre',
                'value' => 'Analyse spatiale',
                'type' => 'text',
                'order' => 7,
            ],
            [
                'page_key' => 'home.services.service2.description',
                'section' => 'home_services',
                'label' => 'Service 2 - Description',
                'value' => 'Études géographiques, diagnostics territoriaux, modélisation spatiale et aide à la prise de décision.',
                'type' => 'textarea',
                'order' => 8,
            ],
            [
                'page_key' => 'home.services.service2.link',
                'section' => 'home_services',
                'label' => 'Service 2 - Lien',
                'value' => '/services',
                'type' => 'text',
                'order' => 9,
            ],
            [
                'page_key' => 'home.services.service2.link_text',
                'section' => 'home_services',
                'label' => 'Service 2 - Texte du lien',
                'value' => 'En savoir plus',
                'type' => 'text',
                'order' => 10,
            ],

            // Service 3 - Gestion de données
            [
                'page_key' => 'home.services.service3.title',
                'section' => 'home_services',
                'label' => 'Service 3 - Titre',
                'value' => 'Gestion de données',
                'type' => 'text',
                'order' => 11,
            ],
            [
                'page_key' => 'home.services.service3.description',
                'section' => 'home_services',
                'label' => 'Service 3 - Description',
                'value' => 'Structuration, traitement et visualisation de bases de données géospatiales fiables et exploitables.',
                'type' => 'textarea',
                'order' => 12,
            ],
            [
                'page_key' => 'home.services.service3.link',
                'section' => 'home_services',
                'label' => 'Service 3 - Lien',
                'value' => '/services',
                'type' => 'text',
                'order' => 13,
            ],
            [
                'page_key' => 'home.services.service3.link_text',
                'section' => 'home_services',
                'label' => 'Service 3 - Texte du lien',
                'value' => 'En savoir plus',
                'type' => 'text',
                'order' => 14,
            ],

            // ==========================================
            // STATISTIQUES - SECTION
            // ==========================================
            [
                'page_key' => 'home.stats.stat1_number',
                'section' => 'home_stats',
                'label' => 'Statistique 1 - Chiffre',
                'value' => '10+',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'home.stats.stat1_label',
                'section' => 'home_stats',
                'label' => 'Statistique 1 - Label',
                'value' => 'Projets réalisés',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'home.stats.stat2_number',
                'section' => 'home_stats',
                'label' => 'Statistique 2 - Chiffre',
                'value' => '5+',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'home.stats.stat2_label',
                'section' => 'home_stats',
                'label' => 'Statistique 2 - Label',
                'value' => 'Années d\'expertise',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'home.stats.stat3_number',
                'section' => 'home_stats',
                'label' => 'Statistique 3 - Chiffre',
                'value' => '100%',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'home.stats.stat3_label',
                'section' => 'home_stats',
                'label' => 'Statistique 3 - Label',
                'value' => 'Satisfaction client',
                'type' => 'text',
                'order' => 6,
            ],
            [
                'page_key' => 'home.stats.stat4_number',
                'section' => 'home_stats',
                'label' => 'Statistique 4 - Chiffre',
                'value' => '24/7',
                'type' => 'text',
                'order' => 7,
            ],
            [
                'page_key' => 'home.stats.stat4_label',
                'section' => 'home_stats',
                'label' => 'Statistique 4 - Label',
                'value' => 'Support disponible',
                'type' => 'text',
                'order' => 8,
            ],

            // ==========================================
            // POURQUOI NOUS - SECTION
            // ==========================================
            [
                'page_key' => 'home.why.title',
                'section' => 'home_why',
                'label' => 'Titre "Pourquoi nous" (supporte HTML)',
                'value' => 'Pourquoi choisir <span class="gradient-text">Geomatop</span> ?',
                'type' => 'textarea',
                'order' => 1,
            ],
            [
                'page_key' => 'home.why.description',
                'section' => 'home_why',
                'label' => 'Description "Pourquoi nous"',
                'value' => 'Une expertise reconnue au service de votre développement territorial',
                'type' => 'textarea',
                'order' => 2,
            ],

            // Avantage 1
            [
                'page_key' => 'home.why.advantage1.title',
                'section' => 'home_why',
                'label' => 'Avantage 1 - Titre',
                'value' => 'Expertise locale',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'home.why.advantage1.description',
                'section' => 'home_why',
                'label' => 'Avantage 1 - Description',
                'value' => 'Connaissance approfondie du territoire comorien',
                'type' => 'textarea',
                'order' => 4,
            ],

            // Avantage 2
            [
                'page_key' => 'home.why.advantage2.title',
                'section' => 'home_why',
                'label' => 'Avantage 2 - Titre',
                'value' => 'Technologies avancées',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'home.why.advantage2.description',
                'section' => 'home_why',
                'label' => 'Avantage 2 - Description',
                'value' => 'GPS/GNSS RTK, drones et logiciels SIG dernière génération',
                'type' => 'textarea',
                'order' => 6,
            ],

            // Avantage 3
            [
                'page_key' => 'home.why.advantage3.title',
                'section' => 'home_why',
                'label' => 'Avantage 3 - Titre',
                'value' => 'Support dédié',
                'type' => 'text',
                'order' => 7,
            ],
            [
                'page_key' => 'home.why.advantage3.description',
                'section' => 'home_why',
                'label' => 'Avantage 3 - Description',
                'value' => 'Accompagnement personnalisé tout au long du projet',
                'type' => 'textarea',
                'order' => 8,
            ],

            // ==========================================
            // CTA FINAL - SECTION
            // ==========================================
            [
                'page_key' => 'home.cta.title',
                'section' => 'home_cta',
                'label' => 'Titre CTA',
                'value' => 'Vous avez un projet cartographique ?',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'home.cta.description',
                'section' => 'home_cta',
                'label' => 'Description CTA',
                'value' => 'Discutons de vos besoins et construisons une solution géomatique sur mesure adaptée à vos objectifs.',
                'type' => 'textarea',
                'order' => 2,
            ],
            [
                'page_key' => 'home.cta.primary_text',
                'section' => 'home_cta',
                'label' => 'Texte bouton principal',
                'value' => 'Demander un devis gratuit',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'home.cta.primary_link',
                'section' => 'home_cta',
                'label' => 'Lien bouton principal',
                'value' => '/contact',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'home.cta.secondary_text',
                'section' => 'home_cta',
                'label' => 'Texte bouton secondaire',
                'value' => 'Appelez-nous',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'home.cta.phone',
                'section' => 'home_cta',
                'label' => 'Numéro de téléphone',
                'value' => '+2693412345',
                'type' => 'text',
                'order' => 6,
            ],    
            
            // WHATSAPP
[
    'page_key' => 'contact.whatsapp',
    'section' => 'whatsapp',
    'label' => 'Numéro WhatsApp',
    'value' => '2693643431', // ⚠️ sans espace ni +
    'type' => 'text',
    'order' => 1,
],
[
    'page_key' => 'whatsapp.default_message',
    'section' => 'whatsapp',
    'label' => 'Message par défaut WhatsApp',
    'value' => 'Bonjour, je suis intéressé par vos services de géomatique.',
    'type' => 'textarea',
    'order' => 2,
],
[
    'page_key' => 'whatsapp.tooltip',
    'section' => 'whatsapp',
    'label' => 'Tooltip bouton WhatsApp',
    'value' => 'Discutez avec nous',
    'type' => 'text',
    'order' => 3,
],
[
    'page_key' => 'whatsapp.aria_label',
    'section' => 'whatsapp',
    'label' => 'Aria label WhatsApp (accessibilité)',
    'value' => 'Contactez-nous sur WhatsApp',
    'type' => 'text',
    'order' => 4,
],

            
        ];

        foreach ($contents as $content) {
            PageContent::updateOrCreate(
                ['page_key' => $content['page_key']],
                $content
            );
        }

        $this->command->info('✅ Page d\'accueil : ' . count($contents) . ' contenus créés/mis à jour avec succès !');
    }
}

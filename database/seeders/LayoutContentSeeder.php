<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;

class LayoutContentSeeder extends Seeder
{
    /**
     * Seed tous les contenus éditables du layout public
     */
    public function run(): void
    {
        $contents = [
            // ==========================================
            // SITE GLOBAL - META & SEO
            // ==========================================
            [
                'page_key' => 'site.name',
                'section' => 'site_global',
                'label' => 'Nom du site',
                'value' => 'Geomatop',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'site.author',
                'section' => 'site_global',
                'label' => 'Auteur',
                'value' => 'Geomatop',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'site.description',
                'section' => 'site_global',
                'label' => 'Description du site',
                'value' => 'Expert en géomatique, cartographie et SIG aux Comores',
                'type' => 'textarea',
                'order' => 3,
            ],
            [
                'page_key' => 'site.meta_title',
                'section' => 'site_seo',
                'label' => 'Titre SEO par défaut',
                'value' => 'GEOMATOP – Expertise en Topographie & Géomatique aux Comores',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'site.meta_description',
                'section' => 'site_seo',
                'label' => 'Description SEO par défaut',
                'value' => 'Geomatop, leader en solutions géospatiales aux Comores. Cartographie, SIG, topographie et analyse spatiale de haute précision pour vos projets.',
                'type' => 'textarea',
                'order' => 2,
            ],
            [
                'page_key' => 'site.meta_keywords',
                'section' => 'site_seo',
                'label' => 'Mots-clés SEO',
                'value' => 'géomatique, cartographie, SIG, topographie, Comores, analyse spatiale, géolocalisation',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'site.theme_color',
                'section' => 'site_apparence',
                'label' => 'Couleur du thème (hex)',
                'value' => '#1E40AF',
                'type' => 'text',
                'order' => 1,
            ],

            // ==========================================
            // HEADER - NAVIGATION
            // ==========================================
            [
                'page_key' => 'header.site_name',
                'section' => 'header',
                'label' => 'Nom du site (header)',
                'value' => 'GEOMATOP',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'header.tagline',
                'section' => 'header',
                'label' => 'Sous-titre (tagline)',
                'value' => 'Topographie & Géomatique • Comores',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'header.cta_text',
                'section' => 'header',
                'label' => 'Texte du bouton CTA',
                'value' => 'Devis Gratuit',
                'type' => 'text',
                'order' => 3,
            ],

            // ==========================================
            // MENU - NAVIGATION
            // ==========================================
            [
                'page_key' => 'menu.home',
                'section' => 'menu',
                'label' => 'Menu - Accueil',
                'value' => 'Accueil',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'menu.services',
                'section' => 'menu',
                'label' => 'Menu - Services',
                'value' => 'Services',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'menu.realisations',
                'section' => 'menu',
                'label' => 'Menu - Réalisations',
                'value' => 'Réalisations',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'menu.articles',
                'section' => 'menu',
                'label' => 'Menu - Articles',
                'value' => 'Articles',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'menu.contact',
                'section' => 'menu',
                'label' => 'Menu - Contact',
                'value' => 'Contact',
                'type' => 'text',
                'order' => 5,
            ],
            // ==========================================
// HEADER - NAVIGATION
// ==========================================
[
    'page_key' => 'header.site_name',
    'section' => 'header',
    'label' => 'Nom du site (header)',
    'value' => 'GEOMATOP',
    'type' => 'text',
    'order' => 1,
],
[
    'page_key' => 'header.tagline',
    'section' => 'header',
    'label' => 'Sous-titre (tagline)',
    'value' => 'Topographie & Géomatique • Comores',
    'type' => 'text',
    'order' => 2,
],
[
    'page_key' => 'header.cta_text',
    'section' => 'header',
    'label' => 'Texte du bouton CTA',
    'value' => 'Devis Gratuit',
    'type' => 'text',
    'order' => 3,
],

// 👇 AJOUTEZ CES DEUX LIGNES
[
    'page_key' => 'header.logo',
    'section' => 'header',
    'label' => 'Logo Header (Upload)',
    'value' => null,
    'type' => 'media', // 👈 Type MEDIA pour upload
    'order' => 4,
],
[
    'page_key' => 'header.logo_url',
    'section' => 'header',
    'label' => 'Logo Header (URL externe)',
    'value' => '', // Laissez vide ou mettez une URL par défaut
    'type' => 'text',
    'order' => 5,
],

            // ==========================================
            // FOOTER
            // ==========================================
            [
                'page_key' => 'footer.brand_name',
                'section' => 'footer',
                'label' => 'Nom de marque (footer)',
                'value' => 'GEOMATOP',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'footer.brand_subtitle',
                'section' => 'footer',
                'label' => 'Sous-titre de marque',
                'value' => 'Expert en Topographie & Géomatique',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'footer.description',
                'section' => 'footer',
                'label' => 'Description footer',
                'value' => 'Solutions géospatiales de pointe aux Comores. Topographie, Cartographie, SIG et analyse spatiale pour tous vos projets de développement territorial.',
                'type' => 'textarea',
                'order' => 3,
            ],
            [
                'page_key' => 'footer.quick_links_title',
                'section' => 'footer',
                'label' => 'Titre "Liens rapides"',
                'value' => 'Liens rapides',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'footer.contact_title',
                'section' => 'footer',
                'label' => 'Titre "Contact"',
                'value' => 'Contact',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'footer.copyright',
                'section' => 'footer',
                'label' => 'Texte copyright',
                'value' => '© ' . date('Y') . ' Geomatop. Tous droits réservés.',
                'type' => 'text',
                'order' => 6,
            ],
            [
                'page_key' => 'footer.privacy_policy_text',
                'section' => 'footer',
                'label' => 'Texte "Politique de confidentialité"',
                'value' => 'Politique de confidentialité',
                'type' => 'text',
                'order' => 7,
            ],
            [
                'page_key' => 'footer.privacy_policy_url',
                'section' => 'footer',
                'label' => 'URL Politique de confidentialité',
                'value' => '#',
                'type' => 'text',
                'order' => 8,
            ],
            [
                'page_key' => 'footer.terms_text',
                'section' => 'footer',
                'label' => 'Texte "Conditions d\'utilisation"',
                'value' => 'Conditions d\'utilisation',
                'type' => 'text',
                'order' => 9,
            ],
            [
                'page_key' => 'footer.terms_url',
                'section' => 'footer',
                'label' => 'URL Conditions d\'utilisation',
                'value' => '#',
                'type' => 'text',
                'order' => 10,
            ],
            // ==========================================
// FOOTER
// ==========================================
// ... (vos entrées existantes : brand_name, description, etc.)

[
    'page_key' => 'footer.terms_url',
    'section' => 'footer',
    'label' => 'URL Conditions d\'utilisation',
    'value' => '#',
    'type' => 'text',
    'order' => 10,
],

// 👇 AJOUTEZ CES DEUX LIGNES
[
    'page_key' => 'footer.logo',
    'section' => 'footer',
    'label' => 'Logo Footer (Upload)',
    'value' => null,
    'type' => 'media', // 👈 Type MEDIA pour upload
    'order' => 11,
],
[
    'page_key' => 'footer.logo_url',
    'section' => 'footer',
    'label' => 'Logo Footer (URL externe)',
    'value' => '', // Laissez vide ou mettez une URL par défaut
    'type' => 'text',
    'order' => 12,
],
            

            // ==========================================
            // CONTACT - COORDONNÉES
            // ==========================================
            [
                'page_key' => 'contact.email',
                'section' => 'contact_info',
                'label' => 'Email',
                'value' => 'contact@geomatop.com',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'contact.phone',
                'section' => 'contact_info',
                'label' => 'Téléphone',
                'value' => '+269 3643431',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'contact.address',
                'section' => 'contact_info',
                'label' => 'Adresse complète',
                'value' => 'Moroni, Ngazidja',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'contact.city',
                'section' => 'contact_info',
                'label' => 'Ville',
                'value' => 'Moroni',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'contact.region',
                'section' => 'contact_info',
                'label' => 'Région',
                'value' => 'Ngazidja',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'contact.country',
                'section' => 'contact_info',
                'label' => 'Pays',
                'value' => 'Union des Comores',
                'type' => 'text',
                'order' => 6,
            ],

            // ==========================================
            // RÉSEAUX SOCIAUX
            // ==========================================
            [
                'page_key' => 'social.facebook',
                'section' => 'social_media',
                'label' => 'Facebook URL',
                'value' => 'https://facebook.com/geomatop',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'social.twitter',
                'section' => 'social_media',
                'label' => 'Twitter/X URL',
                'value' => 'https://twitter.com/geomatop',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'social.linkedin',
                'section' => 'social_media',
                'label' => 'LinkedIn URL',
                'value' => 'https://linkedin.com/company/geomatop',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'social.instagram',
                'section' => 'social_media',
                'label' => 'Instagram URL',
                'value' => 'https://instagram.com/geomatop',
                'type' => 'text',
                'order' => 4,
            ],

            // ==========================================
            // ACCESSIBILITÉ
            // ==========================================
            [
                'page_key' => 'accessibility.skip_to_content',
                'section' => 'accessibility',
                'label' => 'Texte "Passer au contenu"',
                'value' => 'Passer au contenu principal',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'accessibility.mobile_menu',
                'section' => 'accessibility',
                'label' => 'Label menu mobile',
                'value' => 'Menu mobile',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'accessibility.dark_mode',
                'section' => 'accessibility',
                'label' => 'Label mode sombre',
                'value' => 'Activer le mode sombre',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'accessibility.light_mode',
                'section' => 'accessibility',
                'label' => 'Label mode clair',
                'value' => 'Activer le mode clair',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'accessibility.back_to_top',
                'section' => 'accessibility',
                'label' => 'Label retour en haut',
                'value' => 'Retour en haut',
                'type' => 'text',
                'order' => 5,
            ],

            // ==========================================
            // HOME - HERO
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
                'label' => 'Titre principal',
                'value' => 'Solutions professionnelles de cartographie et d\'analyse spatiale',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'home.hero.description',
                'section' => 'home_hero',
                'label' => 'Description',
                'value' => '<strong>Geomatop</strong> accompagne les institutions publiques, entreprises et projets de développement dans la collecte, l\'analyse et la visualisation de <strong>données géospatiales</strong> aux Comores.',
                'type' => 'textarea',
                'order' => 3,
            ],

            // ==========================================
            // HOME - STATS
            // ==========================================
            [
                'page_key' => 'home.stats.projets',
                'section' => 'home_stats',
                'label' => 'Stat - Projets',
                'value' => '10+',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'home.stats.annees',
                'section' => 'home_stats',
                'label' => 'Stat - Années',
                'value' => '5+',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'home.stats.precision',
                'section' => 'home_stats',
                'label' => 'Stat - Précision',
                'value' => '100%',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'home.stats.projets_realises',
                'section' => 'home_stats',
                'label' => 'Projets réalisés',
                'value' => '10+',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'home.stats.annees_expertise',
                'section' => 'home_stats',
                'label' => 'Années d\'expertise',
                'value' => '5+',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'home.stats.satisfaction',
                'section' => 'home_stats',
                'label' => 'Satisfaction client',
                'value' => '100%',
                'type' => 'text',
                'order' => 6,
            ],
            [
                'page_key' => 'home.stats.support',
                'section' => 'home_stats',
                'label' => 'Support',
                'value' => '24/7',
                'type' => 'text',
                'order' => 7,
            ],

            // ==========================================
            // HOME - SERVICES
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
                'page_key' => 'home_services_service2_title',
                'section' => 'home_services',
                'label' => 'Service 2 - Titre',
                'value' => 'Analyse spatiale',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'home.services.service2.description',
                'section' => 'home_services',
                'label' => 'Service 2 - Description',
                'value' => 'Études géographiques, diagnostics territoriaux, modélisation spatiale et aide à la prise de décision.',
                'type' => 'textarea',
                'order' => 6,
            ],
            [
                'page_key' => 'home.services.service3.title',
                'section' => 'home_services',
                'label' => 'Service 3 - Titre',
                'value' => 'Gestion de données',
                'type' => 'text',
                'order' => 7,
            ],
            [
                'page_key' => 'home.services.service3.description',
                'section' => 'home_services',
                'label' => 'Service 3 - Description',
                'value' => 'Structuration, traitement et visualisation de bases de données géospatiales fiables et exploitables.',
                'type' => 'textarea',
                'order' => 8,
            ],

            // ==========================================
            // HOME - POURQUOI NOUS
            // ==========================================
            [
                'page_key' => 'home.why.title',
                'section' => 'home_why',
                'label' => 'Titre "Pourquoi nous"',
                'value' => 'Pourquoi choisir <span class="gradient-text">Geomatop</span> ?',
                'type' => 'text',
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
                'type' => 'text',
                'order' => 4,
            ],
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
                'type' => 'text',
                'order' => 6,
            ],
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
                'type' => 'text',
                'order' => 8,
            ],

            // ==========================================
            // HOME - CTA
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

            // ==========================================
            // SERVICES PAGE
            // ==========================================
            [
                'page_key' => 'services.hero.title',
                'section' => 'services_hero',
                'label' => 'Titre Hero Services',
                'value' => 'Nos services en géomatique',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'services.hero.description',
                'section' => 'services_hero',
                'label' => 'Description Hero Services',
                'value' => 'Des solutions géospatiales sur mesure pour analyser, comprendre et valoriser vos territoires avec une précision millimétrique.',
                'type' => 'textarea',
                'order' => 2,
            ],
            [
                'page_key' => 'services.meta_title',
                'section' => 'services_seo',
                'label' => 'Titre SEO Services',
                'value' => 'Nos Services – Geomatop | Solutions Géospatiales aux Comores',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'services.meta_description',
                'section' => 'services_seo',
                'label' => 'Description SEO Services',
                'value' => 'Découvrez nos services professionnels en géomatique, SIG, cartographie et analyse spatiale. Expertise reconnue aux Comores.',
                'type' => 'textarea',
                'order' => 2,
            ],
            // ==========================================
// SITE GLOBAL - IMAGES
// ==========================================
[
    'page_key' => 'site.favicon',
    'section' => 'site_images',
    'label' => 'Favicon (Upload)',
    'value' => null,
    'type' => 'media',
    'order' => 1,
],
[
    'page_key' => 'site.apple_touch_icon',
    'section' => 'site_images',
    'label' => 'Apple Touch Icon (Upload)',
    'value' => null,
    'type' => 'media',
    'order' => 2,
],
[
    'page_key' => 'site.og_image',
    'section' => 'site_images',
    'label' => 'Image Open Graph (Upload)',
    'value' => null,
    'type' => 'media',
    'order' => 3,
],
[
    'page_key' => 'site.logo',
    'section' => 'site_images',
    'label' => 'Logo principal du site (Upload)',
    'value' => null,
    'type' => 'media',
    'order' => 4,
],

            // ==========================================
            // RÉALISATIONS PAGE
            // ==========================================
            [
                'page_key' => 'realisations.hero.title',
                'section' => 'realisations_hero',
                'label' => 'Titre Hero Réalisations',
                'value' => 'Nos réalisations',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'realisations.hero.description',
                'section' => 'realisations_hero',
                'label' => 'Description Hero Réalisations',
                'value' => 'Découvrez nos projets de cartographie, SIG et analyse spatiale réalisés aux Comores.',
                'type' => 'textarea',
                'order' => 2,
            ],
            [
                'page_key' => 'realisations.meta_title',
                'section' => 'realisations_seo',
                'label' => 'Titre SEO Réalisations',
                'value' => 'Nos Réalisations – Geomatop | Projets Géomatiques aux Comores',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'realisations.meta_description',
                'section' => 'realisations_seo',
                'label' => 'Description SEO Réalisations',
                'value' => 'Découvrez nos projets de cartographie, SIG et analyse spatiale réalisés aux Comores.',
                'type' => 'textarea',
                'order' => 2,
            ],

            // ==========================================
            // ARTICLES PAGE
            // ==========================================
            [
                'page_key' => 'articles.hero.title',
                'section' => 'articles_hero',
                'label' => 'Titre Hero Articles',
                'value' => 'Articles & Analyses',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'articles.hero.description',
                'section' => 'articles_hero',
                'label' => 'Description Hero Articles',
                'value' => 'Veille technologique, expertise et retours d\'expérience autour du SIG, de la cartographie et des solutions géospatiales aux Comores.',
                'type' => 'textarea',
                'order' => 2,
            ],
            [
                'page_key' => 'articles.meta_title',
                'section' => 'articles_seo',
                'label' => 'Titre SEO Articles',
                'value' => 'Articles & Actualités – Geomatop | Blog Géomatique aux Comores',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'articles.meta_description',
                'section' => 'articles_seo',
                'label' => 'Description SEO Articles',
                'value' => 'Découvrez nos articles, analyses et actualités autour de la géomatique, du SIG et des solutions spatiales aux Comores.',
                'type' => 'textarea',
                'order' => 2,
            ],

            // ==========================================
            // CONTACT PAGE
            // ==========================================
            [
                'page_key' => 'contact.hero.title',
                'section' => 'contact_hero',
                'label' => 'Titre Hero Contact',
                'value' => 'Parlons de votre territoire',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'contact.hero.description',
                'section' => 'contact_hero',
                'label' => 'Description Hero Contact',
                'value' => 'Geomatop accompagne les institutions, entreprises et projets de développement aux Comores dans leurs besoins en cartographie, SIG et analyse spatiale de haute précision.',
                'type' => 'textarea',
                'order' => 2,
            ],
            [
                'page_key' => 'contact.meta_title',
                'section' => 'contact_seo',
                'label' => 'Titre SEO Contact',
                'value' => 'Contact – Geomatop | Expert en Géomatique aux Comores',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'contact.meta_description',
                'section' => 'contact_seo',
                'label' => 'Description SEO Contact',
                'value' => 'Contactez Geomatop – Leader en cartographie, SIG et analyse spatiale aux Comores. Solutions géospatiales professionnelles pour vos projets.',
                'type' => 'textarea',
                'order' => 2,
            ],
        ];

        foreach ($contents as $content) {
            PageContent::updateOrCreate(
                ['page_key' => $content['page_key']],
                $content
            );
        }

        $this->command->info('✅ ' . count($contents) . ' contenus de layout créés/mis à jour avec succès !');
    }
}

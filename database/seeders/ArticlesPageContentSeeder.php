<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;

class ArticlesPageContentSeeder extends Seeder
{
    /**
     * Seeder pour les pages Articles
     * - articles.blade.php (liste des articles)
     * - article-show.blade.php (détail d'un article)
     */
    public function run(): void
    {
        $contents = [
            
            // ==========================================
            // ARTICLES - SEO / META
            // ==========================================
            [
                'page_key' => 'articles.meta_title',
                'section' => 'articles_seo',
                'label' => 'Titre SEO',
                'value' => 'Articles & Actualités – Geomatop | Blog Géomatique aux Comores',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'articles.meta_description',
                'section' => 'articles_seo',
                'label' => 'Description SEO',
                'value' => 'Découvrez nos articles, analyses et actualités autour de la géomatique, du SIG et des solutions spatiales aux Comores.',
                'type' => 'textarea',
                'order' => 2,
            ],

            // ==========================================
            // ARTICLES - HERO
            // ==========================================
            [
                'page_key' => 'articles.breadcrumb.home',
                'section' => 'articles_hero',
                'label' => 'Breadcrumb - Accueil',
                'value' => 'Accueil',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'articles.breadcrumb.current',
                'section' => 'articles_hero',
                'label' => 'Breadcrumb - Page actuelle',
                'value' => 'Articles',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'articles.hero.badge',
                'section' => 'articles_hero',
                'label' => 'Badge Hero',
                'value' => 'Blog & Actualités',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'articles.hero.title',
                'section' => 'articles_hero',
                'label' => 'Titre Hero (supporte HTML)',
                'value' => 'Articles & <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-purple-400">Analyses</span>',
                'type' => 'textarea',
                'order' => 4,
            ],
            [
                'page_key' => 'articles.hero.description',
                'section' => 'articles_hero',
                'label' => 'Description Hero (supporte HTML)',
                'value' => 'Veille technologique, expertise et retours d\'expérience autour du <strong>SIG</strong>, de la <strong>cartographie</strong> et des solutions géospatiales aux <strong>Comores</strong>.',
                'type' => 'html',
                'order' => 5,
            ],
            
            // Hero - Stats
            [
                'page_key' => 'articles.hero.stat1_number',
                'section' => 'articles_hero',
                'label' => 'Stat 1 - Chiffre',
                'value' => '50+',
                'type' => 'text',
                'order' => 6,
            ],
            [
                'page_key' => 'articles.hero.stat1_label',
                'section' => 'articles_hero',
                'label' => 'Stat 1 - Label',
                'value' => 'Articles',
                'type' => 'text',
                'order' => 7,
            ],
            [
                'page_key' => 'articles.hero.stat2_number',
                'section' => 'articles_hero',
                'label' => 'Stat 2 - Chiffre',
                'value' => '100%',
                'type' => 'text',
                'order' => 8,
            ],
            [
                'page_key' => 'articles.hero.stat2_label',
                'section' => 'articles_hero',
                'label' => 'Stat 2 - Label',
                'value' => 'Expertise',
                'type' => 'text',
                'order' => 9,
            ],
            [
                'page_key' => 'articles.hero.stat3_number',
                'section' => 'articles_hero',
                'label' => 'Stat 3 - Chiffre',
                'value' => 'Gratuit',
                'type' => 'text',
                'order' => 10,
            ],
            [
                'page_key' => 'articles.hero.stat3_label',
                'section' => 'articles_hero',
                'label' => 'Stat 3 - Label',
                'value' => 'Accès libre',
                'type' => 'text',
                'order' => 11,
            ],

            // ==========================================
            // ARTICLES - LISTE
            // ==========================================
            [
                'page_key' => 'articles.card.badge',
                'section' => 'articles_list',
                'label' => 'Badge des cards',
                'value' => 'Article',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'articles.card.cta_text',
                'section' => 'articles_list',
                'label' => 'Texte CTA des cards',
                'value' => 'Lire l\'article',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'articles.card.reading_time',
                'section' => 'articles_list',
                'label' => 'Temps de lecture par défaut',
                'value' => '5 min',
                'type' => 'text',
                'order' => 3,
            ],
            
            // État vide
            [
                'page_key' => 'articles.empty.title',
                'section' => 'articles_list',
                'label' => 'Titre état vide',
                'value' => 'Aucun article disponible',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'articles.empty.description',
                'section' => 'articles_list',
                'label' => 'Description état vide',
                'value' => 'Nos premiers articles seront bientôt publiés. Revenez nous voir !',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'articles.empty.cta_text',
                'section' => 'articles_list',
                'label' => 'Texte CTA état vide',
                'value' => 'Retour à l\'accueil',
                'type' => 'text',
                'order' => 6,
            ],

            // ==========================================
            // ARTICLES - NEWSLETTER
            // ==========================================
            [
                'page_key' => 'articles.newsletter.title',
                'section' => 'articles_newsletter',
                'label' => 'Titre Newsletter',
                'value' => 'Restez informé',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'articles.newsletter.description',
                'section' => 'articles_newsletter',
                'label' => 'Description Newsletter',
                'value' => 'Recevez nos derniers articles et actualités directement dans votre boîte mail',
                'type' => 'textarea',
                'order' => 2,
            ],
            [
                'page_key' => 'articles.newsletter.placeholder',
                'section' => 'articles_newsletter',
                'label' => 'Placeholder email',
                'value' => 'votre@email.com',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'articles.newsletter.button_text',
                'section' => 'articles_newsletter',
                'label' => 'Texte bouton',
                'value' => 'S\'abonner',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'articles.newsletter.reassurance',
                'section' => 'articles_newsletter',
                'label' => 'Texte de réassurance',
                'value' => '🔒 Vos données sont sécurisées • Désabonnement facile',
                'type' => 'textarea',
                'order' => 5,
            ],

            // ==========================================
            // ARTICLE SHOW - HERO
            // ==========================================
            [
                'page_key' => 'article_show.breadcrumb.home',
                'section' => 'article_show_hero',
                'label' => 'Breadcrumb - Accueil',
                'value' => 'Accueil',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'article_show.breadcrumb.articles',
                'section' => 'article_show_hero',
                'label' => 'Breadcrumb - Articles',
                'value' => 'Articles',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'article_show.hero.badge',
                'section' => 'article_show_hero',
                'label' => 'Badge Hero',
                'value' => 'Article',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'article_show.hero.reading_time_label',
                'section' => 'article_show_hero',
                'label' => 'Label temps de lecture',
                'value' => 'min de lecture',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'article_show.hero.views_label',
                'section' => 'article_show_hero',
                'label' => 'Label vues',
                'value' => 'vues',
                'type' => 'text',
                'order' => 5,
            ],

            // ==========================================
            // ARTICLE SHOW - SIDEBAR / TOC
            // ==========================================
            [
                'page_key' => 'article_show.toc.title',
                'section' => 'article_show_toc',
                'label' => 'Titre table des matières',
                'value' => 'Dans cet article',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'article_show.toc.summary_label',
                'section' => 'article_show_toc',
                'label' => 'Label résumé',
                'value' => 'Résumé',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'article_show.toc.content_label',
                'section' => 'article_show_toc',
                'label' => 'Label contenu',
                'value' => 'Article complet',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'article_show.toc.projects_label',
                'section' => 'article_show_toc',
                'label' => 'Label réalisations',
                'value' => 'Réalisations',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'article_show.toc.share_title',
                'section' => 'article_show_toc',
                'label' => 'Titre section partage',
                'value' => 'Partager',
                'type' => 'text',
                'order' => 5,
            ],

            // ==========================================
            // ARTICLE SHOW - CONTENU
            // ==========================================
            [
                'page_key' => 'article_show.content.summary_title',
                'section' => 'article_show_content',
                'label' => 'Titre section résumé',
                'value' => 'En résumé',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'article_show.content.projects_title',
                'section' => 'article_show_content',
                'label' => 'Titre réalisations associées',
                'value' => 'Réalisations associées',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'article_show.content.back_to_articles',
                'section' => 'article_show_content',
                'label' => 'Texte retour aux articles',
                'value' => 'Tous les articles',
                'type' => 'text',
                'order' => 3,
            ],

            // ==========================================
            // ARTICLE SHOW - CTA
            // ==========================================
            [
                'page_key' => 'article_show.cta.title',
                'section' => 'article_show_cta',
                'label' => 'Titre CTA',
                'value' => 'Un projet en géomatique ?',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'article_show.cta.description',
                'section' => 'article_show_cta',
                'label' => 'Description CTA',
                'value' => 'Discutons de vos besoins et trouvons ensemble la solution idéale',
                'type' => 'textarea',
                'order' => 2,
            ],
            [
                'page_key' => 'article_show.cta.button_text',
                'section' => 'article_show_cta',
                'label' => 'Texte bouton',
                'value' => 'Contactez-nous',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'article_show.cta.button_link',
                'section' => 'article_show_cta',
                'label' => 'Lien bouton',
                'value' => '/contact',
                'type' => 'text',
                'order' => 4,
            ],

            // ==========================================
            // ARTICLE SHOW - ARTICLES SIMILAIRES
            // ==========================================
            [
                'page_key' => 'article_show.related.title',
                'section' => 'article_show_related',
                'label' => 'Titre articles similaires',
                'value' => 'Articles similaires',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'article_show.related.description',
                'section' => 'article_show_related',
                'label' => 'Description articles similaires',
                'value' => 'Continuez votre lecture avec ces articles connexes',
                'type' => 'textarea',
                'order' => 2,
            ],
            [
                'page_key' => 'article_show.related.view_all_text',
                'section' => 'article_show_related',
                'label' => 'Texte "Voir tous les articles"',
                'value' => 'Voir tous les articles',
                'type' => 'text',
                'order' => 3,
            ],

            // ==========================================
            // ARTICLE SHOW - ENGAGEMENT
            // ==========================================
            [
                'page_key' => 'article_show.engagement.helpful_title',
                'section' => 'article_show_engagement',
                'label' => 'Titre feedback utilité',
                'value' => 'Cet article vous a-t-il été utile ?',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'article_show.engagement.yes_text',
                'section' => 'article_show_engagement',
                'label' => 'Texte bouton Oui',
                'value' => 'Oui',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'article_show.engagement.no_text',
                'section' => 'article_show_engagement',
                'label' => 'Texte bouton Non',
                'value' => 'Non',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'article_show.engagement.thank_you',
                'section' => 'article_show_engagement',
                'label' => 'Message de remerciement',
                'value' => 'Merci pour votre retour ! 🙏',
                'type' => 'text',
                'order' => 4,
            ],

            // ==========================================
            // ARTICLE SHOW - AUTEUR
            // ==========================================
            [
                'page_key' => 'article_show.author.label',
                'section' => 'article_show_author',
                'label' => 'Label auteur',
                'value' => 'Écrit par',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'article_show.author.default_name',
                'section' => 'article_show_author',
                'label' => 'Nom auteur par défaut',
                'value' => 'L\'équipe Geomatop',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'article_show.author.default_bio',
                'section' => 'article_show_author',
                'label' => 'Biographie par défaut',
                'value' => 'Experts en géomatique et solutions spatiales aux Comores',
                'type' => 'textarea',
                'order' => 3,
            ],

            // ==========================================
            // PARTAGE SOCIAL - LABELS
            // ==========================================
            [
                'page_key' => 'social.share.facebook_title',
                'section' => 'social_share',
                'label' => 'Titre partage Facebook',
                'value' => 'Partager sur Facebook',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'social.share.twitter_title',
                'section' => 'social_share',
                'label' => 'Titre partage Twitter',
                'value' => 'Partager sur Twitter',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'social.share.linkedin_title',
                'section' => 'social_share',
                'label' => 'Titre partage LinkedIn',
                'value' => 'Partager sur LinkedIn',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'social.share.whatsapp_title',
                'section' => 'social_share',
                'label' => 'Titre partage WhatsApp',
                'value' => 'Partager sur WhatsApp',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'social.share.copy_link_title',
                'section' => 'social_share',
                'label' => 'Titre copier le lien',
                'value' => 'Copier le lien',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'social.share.copied_message',
                'section' => 'social_share',
                'label' => 'Message lien copié',
                'value' => 'Lien copié !',
                'type' => 'text',
                'order' => 6,
            ],
        ];

        foreach ($contents as $content) {
            PageContent::updateOrCreate(
                ['page_key' => $content['page_key']],
                $content
            );
        }

        $this->command->info('✅ Pages Articles : ' . count($contents) . ' contenus créés/mis à jour avec succès !');
    }
}

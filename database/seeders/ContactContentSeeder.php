<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;

class ContactContentSeeder extends Seeder
{
    /**
     * Seed des contenus de la page Contact
     */
    public function run(): void
    {
        $contents = [
            // ==========================================
            // CONTACT - SEO
            // ==========================================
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

            // ==========================================
            // CONTACT - HERO / EN-TÊTE
            // ==========================================
            [
                'page_key' => 'contact.breadcrumb_home',
                'section' => 'contact_breadcrumb',
                'label' => 'Fil d\'ariane - Accueil',
                'value' => 'Accueil',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'contact.breadcrumb_current',
                'section' => 'contact_breadcrumb',
                'label' => 'Fil d\'ariane - Page actuelle',
                'value' => 'Contact',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'contact.hero.badge',
                'section' => 'contact_hero',
                'label' => 'Badge Hero',
                'value' => 'Nous sommes disponibles 24/7',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'contact.hero.title',
                'section' => 'contact_hero',
                'label' => 'Titre principal',
                'value' => 'Parlons de votre <span class="gradient-text">territoire</span>',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'contact.hero.description',
                'section' => 'contact_hero',
                'label' => 'Description',
                'value' => '<strong>Geomatop</strong> accompagne les institutions, entreprises et projets de développement aux <span class="text-blue-600 font-semibold">Comores</span> dans leurs besoins en cartographie, SIG et analyse spatiale de <strong>haute précision</strong>.',
                'type' => 'textarea',
                'order' => 3,
            ],

            // ==========================================
            // CONTACT - COORDONNÉES (CARDS)
            // ==========================================
            [
                'page_key' => 'contact.card_location.title',
                'section' => 'contact_cards',
                'label' => 'Card Localisation - Titre',
                'value' => 'Localisation',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'contact.card_location.value',
                'section' => 'contact_cards',
                'label' => 'Card Localisation - Valeur',
                'value' => 'Union des Comores',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'contact.card_email.title',
                'section' => 'contact_cards',
                'label' => 'Card Email - Titre',
                'value' => 'Email',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'contact.card_email.value',
                'section' => 'contact_cards',
                'label' => 'Card Email - Valeur',
                'value' => 'contact@geomatop.com',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'contact.card_phone.title',
                'section' => 'contact_cards',
                'label' => 'Card Téléphone - Titre',
                'value' => 'Téléphone',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'contact.card_phone.value',
                'section' => 'contact_cards',
                'label' => 'Card Téléphone - Valeur',
                'value' => '+269 34 12 345',
                'type' => 'text',
                'order' => 6,
            ],
            [
                'page_key' => 'contact.card_hours.title',
                'section' => 'contact_cards',
                'label' => 'Card Horaires - Titre',
                'value' => 'Horaires',
                'type' => 'text',
                'order' => 7,
            ],
            [
                'page_key' => 'contact.card_hours.value',
                'section' => 'contact_cards',
                'label' => 'Card Horaires - Valeur',
                'value' => 'Lun-Ven: 8h-17h',
                'type' => 'text',
                'order' => 8,
            ],

            // ==========================================
            // CONTACT - CARTE / MAP
            // ==========================================
            [
                'page_key' => 'contact.map.location_text',
                'section' => 'contact_map',
                'label' => 'Texte localisation carte',
                'value' => '📍 Moroni, Comores',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'contact.map.iframe_title',
                'section' => 'contact_map',
                'label' => 'Titre iframe carte',
                'value' => 'Localisation Geomatop aux Comores',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'contact.map.url',
                'section' => 'contact_map',
                'label' => 'URL Google Maps',
                'value' => 'https://maps.google.com/maps?q=Moroni,Comores&t=&z=12&ie=UTF8&iwloc=&output=embed',
                'type' => 'text',
                'order' => 3,
            ],

            // ==========================================
            // CONTACT - FORMULAIRE - EN-TÊTE
            // ==========================================
            [
                'page_key' => 'contact.form.title',
                'section' => 'contact_form',
                'label' => 'Titre du formulaire',
                'value' => 'Démarrons votre projet',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'contact.form.subtitle',
                'section' => 'contact_form',
                'label' => 'Sous-titre du formulaire',
                'value' => 'Réponse garantie sous <strong>24h ouvrées</strong>',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'contact.form.success_message',
                'section' => 'contact_form',
                'label' => 'Message de succès',
                'value' => '✓ Votre message a été envoyé avec succès ! Nous vous répondrons dans les 24h.',
                'type' => 'textarea',
                'order' => 3,
            ],

            // ==========================================
            // CONTACT - FORMULAIRE - CHAMPS
            // ==========================================
            [
                'page_key' => 'contact.form.field_name_label',
                'section' => 'contact_form_fields',
                'label' => 'Label - Nom complet',
                'value' => 'Nom complet',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'contact.form.field_name_placeholder',
                'section' => 'contact_form_fields',
                'label' => 'Placeholder - Nom',
                'value' => 'Votre nom et prénom',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'contact.form.field_email_label',
                'section' => 'contact_form_fields',
                'label' => 'Label - Email',
                'value' => 'Email professionnel',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'contact.form.field_email_placeholder',
                'section' => 'contact_form_fields',
                'label' => 'Placeholder - Email',
                'value' => 'votre.email@entreprise.com',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'contact.form.field_phone_label',
                'section' => 'contact_form_fields',
                'label' => 'Label - Téléphone',
                'value' => 'Téléphone',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'contact.form.field_phone_placeholder',
                'section' => 'contact_form_fields',
                'label' => 'Placeholder - Téléphone',
                'value' => '+269 XX XX XXX',
                'type' => 'text',
                'order' => 6,
            ],
            [
                'page_key' => 'contact.form.field_project_label',
                'section' => 'contact_form_fields',
                'label' => 'Label - Type de projet',
                'value' => 'Type de projet',
                'type' => 'text',
                'order' => 7,
            ],
            [
                'page_key' => 'contact.form.field_project_placeholder',
                'section' => 'contact_form_fields',
                'label' => 'Placeholder - Type de projet',
                'value' => 'Sélectionnez votre besoin',
                'type' => 'text',
                'order' => 8,
            ],
            [
                'page_key' => 'contact.form.field_subject_label',
                'section' => 'contact_form_fields',
                'label' => 'Label - Sujet',
                'value' => 'Sujet du projet',
                'type' => 'text',
                'order' => 9,
            ],
            [
                'page_key' => 'contact.form.field_subject_placeholder',
                'section' => 'contact_form_fields',
                'label' => 'Placeholder - Sujet',
                'value' => 'Résumez votre projet en quelques mots',
                'type' => 'text',
                'order' => 10,
            ],
            [
                'page_key' => 'contact.form.field_message_label',
                'section' => 'contact_form_fields',
                'label' => 'Label - Message',
                'value' => 'Décrivez votre projet',
                'type' => 'text',
                'order' => 11,
            ],
            [
                'page_key' => 'contact.form.field_message_placeholder',
                'section' => 'contact_form_fields',
                'label' => 'Placeholder - Message',
                'value' => 'Décrivez en détail votre projet, vos objectifs, votre échéance et tout autre information pertinente...',
                'type' => 'textarea',
                'order' => 12,
            ],
            [
                'page_key' => 'contact.form.field_attachment_label',
                'section' => 'contact_form_fields',
                'label' => 'Label - Pièce jointe',
                'value' => 'Pièce jointe',
                'type' => 'text',
                'order' => 13,
            ],
            [
                'page_key' => 'contact.form.field_attachment_hint',
                'section' => 'contact_form_fields',
                'label' => 'Indication - Pièce jointe',
                'value' => '(Optionnel - PDF, Image, Plans...)',
                'type' => 'text',
                'order' => 14,
            ],
            [
                'page_key' => 'contact.form.field_attachment_text',
                'section' => 'contact_form_fields',
                'label' => 'Texte zone de drop',
                'value' => '<span class="font-semibold text-blue-600 dark:text-blue-400">Cliquez pour parcourir</span> ou glissez un fichier',
                'type' => 'text',
                'order' => 15,
            ],
            [
                'page_key' => 'contact.form.field_attachment_formats',
                'section' => 'contact_form_fields',
                'label' => 'Formats acceptés',
                'value' => 'PDF, DOC, Images (max 10 Mo)',
                'type' => 'text',
                'order' => 16,
            ],

            // ==========================================
            // CONTACT - OPTIONS TYPE DE PROJET
            // ==========================================
            [
                'page_key' => 'contact.form.project_type_1',
                'section' => 'contact_project_types',
                'label' => 'Type projet 1',
                'value' => 'Cartographie & Topographie',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'contact.form.project_type_2',
                'section' => 'contact_project_types',
                'label' => 'Type projet 2',
                'value' => 'Système d\'Information Géographique (SIG)',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'contact.form.project_type_3',
                'section' => 'contact_project_types',
                'label' => 'Type projet 3',
                'value' => 'Analyse spatiale',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'contact.form.project_type_4',
                'section' => 'contact_project_types',
                'label' => 'Type projet 4',
                'value' => 'Formation & Accompagnement',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'contact.form.project_type_5',
                'section' => 'contact_project_types',
                'label' => 'Type projet 5',
                'value' => 'Consultation gratuite',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'contact.form.project_type_6',
                'section' => 'contact_project_types',
                'label' => 'Type projet 6',
                'value' => 'Autre projet',
                'type' => 'text',
                'order' => 6,
            ],

            // ==========================================
            // CONTACT - RGPD & VALIDATION
            // ==========================================
            [
                'page_key' => 'contact.form.consent_text',
                'section' => 'contact_form_validation',
                'label' => 'Texte consentement RGPD',
                'value' => 'J\'accepte que mes données soient collectées et traitées pour répondre à ma demande.',
                'type' => 'textarea',
                'order' => 1,
            ],
            [
                'page_key' => 'contact.form.privacy_link_text',
                'section' => 'contact_form_validation',
                'label' => 'Texte lien politique confidentialité',
                'value' => 'Politique de confidentialité',
                'type' => 'text',
                'order' => 2,
            ],
            [
                'page_key' => 'contact.form.privacy_link_url',
                'section' => 'contact_form_validation',
                'label' => 'URL politique confidentialité',
                'value' => '#',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'contact.form.submit_button_text',
                'section' => 'contact_form_validation',
                'label' => 'Texte bouton envoyer',
                'value' => 'Envoyer ma demande',
                'type' => 'text',
                'order' => 4,
            ],
            [
                'page_key' => 'contact.form.submit_button_loading',
                'section' => 'contact_form_validation',
                'label' => 'Texte bouton en cours d\'envoi',
                'value' => 'Envoi en cours...',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'contact.form.security_text',
                'section' => 'contact_form_validation',
                'label' => 'Texte sécurité',
                'value' => '🔒 Vos données sont sécurisées et confidentielles',
                'type' => 'text',
                'order' => 6,
            ],

            // ==========================================
            // CONTACT - SECTION CONFIANCE
            // ==========================================
            [
                'page_key' => 'contact.trust.title',
                'section' => 'contact_trust',
                'label' => 'Titre section confiance',
                'value' => 'Pourquoi choisir <span class="gradient-text">Geomatop</span> ?',
                'type' => 'text',
                'order' => 1,
            ],
            [
                'page_key' => 'contact.trust.description',
                'section' => 'contact_trust',
                'label' => 'Description section confiance',
                'value' => 'Une expertise reconnue au service de votre développement territorial',
                'type' => 'textarea',
                'order' => 2,
            ],

            // Avantage 1
            [
                'page_key' => 'contact.trust.advantage1.title',
                'section' => 'contact_trust',
                'label' => 'Avantage 1 - Titre',
                'value' => 'Expertise locale',
                'type' => 'text',
                'order' => 3,
            ],
            [
                'page_key' => 'contact.trust.advantage1.description',
                'section' => 'contact_trust',
                'label' => 'Avantage 1 - Description',
                'value' => 'Une connaissance approfondie du territoire comorien et de ses spécificités géographiques.',
                'type' => 'textarea',
                'order' => 4,
            ],

            // Avantage 2
            [
                'page_key' => 'contact.trust.advantage2.title',
                'section' => 'contact_trust',
                'label' => 'Avantage 2 - Titre',
                'value' => 'Technologies avancées',
                'type' => 'text',
                'order' => 5,
            ],
            [
                'page_key' => 'contact.trust.advantage2.description',
                'section' => 'contact_trust',
                'label' => 'Avantage 2 - Description',
                'value' => 'Équipements GPS/GNSS RTK, drones professionnels et logiciels SIG dernière génération.',
                'type' => 'textarea',
                'order' => 6,
            ],

            // Avantage 3
            [
                'page_key' => 'contact.trust.advantage3.title',
                'section' => 'contact_trust',
                'label' => 'Avantage 3 - Titre',
                'value' => 'Support dédié',
                'type' => 'text',
                'order' => 7,
            ],
            [
                'page_key' => 'contact.trust.advantage3.description',
                'section' => 'contact_trust',
                'label' => 'Avantage 3 - Description',
                'value' => 'Accompagnement personnalisé et support technique continu tout au long de votre projet.',
                'type' => 'textarea',
                'order' => 8,
            ],
        ];

        foreach ($contents as $content) {
            PageContent::updateOrCreate(
                ['page_key' => $content['page_key']],
                $content
            );
        }

        $this->command->info('✅ ' . count($contents) . ' contenus de la page Contact créés/mis à jour avec succès !');
    }
}

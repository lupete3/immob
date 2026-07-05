<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'key';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'key',
        'value',
        'group',
    ];

    protected $casts = [
        'value' => 'array',
    ];

    /**
     * Get all homepage settings with defaults merged.
     */
    public static function getHomepageSettings(): array
    {
        $defaults = [
            'header_logo_text' => 'IP',
            'header_title' => 'ImmoPro',
            'header_subtitle' => 'Foncier securise',
            'header_bg_color' => '#ffffff',
            'header_text_color' => '#0f172a',
            
            'header_nav_home' => 'Accueil',
            'header_nav_plots' => 'Parcelles',
            'header_nav_features' => 'Garanties',
            'header_nav_contact' => 'Contact',
            
            'footer_logo_text' => 'IP',
            'footer_title' => 'ImmoPro',
            'footer_description' => 'Vitrine et outil de gestion pour agences immobilieres: parcelles verifiees, ventes suivies et paiements documentes.',
            'footer_bg_color' => '#0f172a',
            'footer_text_color' => '#cbd5e1',
            'footer_copyright' => 'ImmoPro. Tous droits reserves.',
            'footer_address' => 'Goma, Nord-Kivu',
            'footer_phone' => '+243 999 999 999',
            'footer_email' => 'contact@immopro.cd',
            
            'hero_badge' => 'Parcelles verifiees a Goma',
            'hero_title' => 'Achetez une parcelle avec un dossier clair, pas avec des promesses.',
            'hero_description' => 'Consultez des terrains disponibles, comparez les surfaces et lancez une visite avec une agence qui documente les titres, les paiements et chaque etape de la vente.',
            'hero_btn_primary_text' => 'Voir les parcelles',
            'hero_btn_primary_url' => '#parcelles',
            'hero_btn_secondary_text' => 'Planifier une visite',
            'hero_btn_secondary_url' => '#contact',
            'hero_image' => 'images/hero-background.jpg',
            
            'hero_stat1_number' => '120+',
            'hero_stat1_label' => 'Lots suivis',
            'hero_stat2_number' => '0',
            'hero_stat2_label' => 'Frais caches',
            'hero_stat3_number' => '48h',
            'hero_stat3_label' => 'Dossier pret',
            
            'hero_promo_badge' => 'PARC-HIM-003',
            'hero_promo_title' => 'Parcelle residentielle a Himbi',
            'hero_promo_description' => '400 m2, acces route, quartier residentiel, dossier cadastral disponible.',
            'hero_promo_surface' => '400 m2',
            'hero_promo_price' => '$25k',
            'hero_promo_status' => 'Pret',
            'hero_promo_status_label' => 'Disponible',
            'hero_promo_image' => 'images/promo-parcelle.jpg',
            
            'features' => [
                'Verification cadastrale',
                'Contrats documentes',
                'Paiements suivis',
                'Visites organisees'
            ],
            
            'catalogue_badge' => 'Catalogue public',
            'catalogue_title' => 'Parcelles disponibles',
            'catalogue_description' => 'Filtrez par quartier, budget et surface. Chaque fiche vous donne les informations utiles avant une visite.',
            
            'garanties_badge' => 'Pourquoi ImmoPro',
            'garanties_title' => 'Un achat foncier plus lisible, du premier appel au dernier recu.',
            'garanties_description' => 'Notre approche met l\'accent sur les preuves: localisation, disponibilite, statut legal, echeancier et documents de paiement.',
            'garanties_items' => [
                ['title' => 'Dossier clair', 'description' => 'Les informations importantes sont rassemblees avant la decision d\'achat.'],
                ['title' => 'Prix transparent', 'description' => 'Le prix catalogue, les avances et les tranches restent faciles a suivre.'],
                ['title' => 'Equipe terrain', 'description' => 'Les visites et controles physiques sont organises avec les agents de l\'agence.'],
                ['title' => 'Suivi client', 'description' => 'Les clients gardent une trace des operations, recus et prochaines etapes.']
            ],
            
            'contact_badge' => 'Contact',
            'contact_title' => 'Une parcelle vous interesse?',
            'contact_description' => 'Appelez l\'agence ou demandez une visite. Nous vous orientons vers les parcelles compatibles avec votre budget et votre projet.',
            'contact_address' => 'Himbi, Goma',
            'contact_phone' => '+243 999 999 999',
            'contact_email' => 'contact@immopro.cd',
            
            'primary_color' => '#0d9488', // teal-600
            'secondary_color' => '#0f172a', // slate-900
        ];

        $setting = self::find('homepage_settings');
        if ($setting && is_array($setting->value)) {
            return array_replace_recursive($defaults, $setting->value);
        }

        return $defaults;
    }
}

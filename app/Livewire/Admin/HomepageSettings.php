<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Personnalisation de la page d\'accueil')]
class HomepageSettings extends Component
{
    use WithFileUploads;

    public array $settings = [];

    // Fichiers d'images téléversés temporairement
    public $new_hero_image;
    public $new_hero_promo_image;

    public function mount()
    {
        $this->settings = Setting::getHomepageSettings();
    }

    public function save()
    {
        $this->validate([
            'settings.header_logo_text' => 'required|string|max:50',
            'settings.header_title' => 'required|string|max:100',
            'settings.header_subtitle' => 'required|string|max:150',
            'settings.header_bg_color' => 'required|string|max:20',
            'settings.header_text_color' => 'required|string|max:20',
            'settings.header_nav_home' => 'required|string|max:100',
            'settings.header_nav_plots' => 'required|string|max:100',
            'settings.header_nav_features' => 'required|string|max:100',
            'settings.header_nav_contact' => 'required|string|max:100',

            'settings.footer_logo_text' => 'required|string|max:50',
            'settings.footer_title' => 'required|string|max:100',
            'settings.footer_description' => 'required|string|max:500',
            'settings.footer_bg_color' => 'required|string|max:20',
            'settings.footer_text_color' => 'required|string|max:20',
            'settings.footer_copyright' => 'required|string|max:200',
            'settings.footer_address' => 'required|string|max:200',
            'settings.footer_phone' => 'required|string|max:100',
            'settings.footer_email' => 'required|string|max:100',

            'settings.hero_badge' => 'required|string|max:255',
            'settings.hero_title' => 'required|string|max:255',
            'settings.hero_description' => 'required|string|max:1000',
            'settings.hero_btn_primary_text' => 'required|string|max:100',
            'settings.hero_btn_primary_url' => 'required|string|max:255',
            'settings.hero_btn_secondary_text' => 'required|string|max:100',
            'settings.hero_btn_secondary_url' => 'required|string|max:255',

            'settings.hero_stat1_number' => 'required|string|max:50',
            'settings.hero_stat1_label' => 'required|string|max:100',
            'settings.hero_stat2_number' => 'required|string|max:50',
            'settings.hero_stat2_label' => 'required|string|max:100',
            'settings.hero_stat3_number' => 'required|string|max:50',
            'settings.hero_stat3_label' => 'required|string|max:100',

            'settings.hero_promo_badge' => 'required|string|max:100',
            'settings.hero_promo_title' => 'required|string|max:255',
            'settings.hero_promo_description' => 'required|string|max:500',
            'settings.hero_promo_surface' => 'required|string|max:50',
            'settings.hero_promo_price' => 'required|string|max:50',
            'settings.hero_promo_status' => 'required|string|max:50',
            'settings.hero_promo_status_label' => 'required|string|max:50',

            'settings.features.0' => 'required|string|max:255',
            'settings.features.1' => 'required|string|max:255',
            'settings.features.2' => 'required|string|max:255',
            'settings.features.3' => 'required|string|max:255',

            'settings.catalogue_badge' => 'required|string|max:255',
            'settings.catalogue_title' => 'required|string|max:255',
            'settings.catalogue_description' => 'required|string|max:1000',

            'settings.garanties_badge' => 'required|string|max:255',
            'settings.garanties_title' => 'required|string|max:255',
            'settings.garanties_description' => 'required|string|max:1000',
            'settings.garanties_items.0.title' => 'required|string|max:255',
            'settings.garanties_items.0.description' => 'required|string|max:500',
            'settings.garanties_items.1.title' => 'required|string|max:255',
            'settings.garanties_items.1.description' => 'required|string|max:500',
            'settings.garanties_items.2.title' => 'required|string|max:255',
            'settings.garanties_items.2.description' => 'required|string|max:500',
            'settings.garanties_items.3.title' => 'required|string|max:255',
            'settings.garanties_items.3.description' => 'required|string|max:500',

            'settings.contact_badge' => 'required|string|max:255',
            'settings.contact_title' => 'required|string|max:255',
            'settings.contact_description' => 'required|string|max:1000',
            'settings.contact_address' => 'required|string|max:255',
            'settings.contact_phone' => 'required|string|max:100',
            'settings.contact_email' => 'required|string|max:100',

            'settings.primary_color' => 'required|string|max:20',
            'settings.secondary_color' => 'required|string|max:20',
            'new_hero_image' => 'nullable|image|max:4096',
            'new_hero_promo_image' => 'nullable|image|max:4096',
        ], [], [
            'settings.header_logo_text' => 'Logo entête',
            'settings.header_title' => 'Titre entête',
            'settings.header_subtitle' => 'Slogan entête',
            'settings.header_bg_color' => 'Couleur fond entête',
            'settings.header_text_color' => 'Couleur texte entête',
            'settings.primary_color' => 'Couleur primaire',
            'settings.secondary_color' => 'Couleur secondaire',
            'new_hero_image' => 'Image héro',
            'new_hero_promo_image' => 'Image promo',
        ]);

        if ($this->new_hero_image) {
            $path = $this->new_hero_image->store('homepage', 'public');
            $this->settings['hero_image'] = $path;
        }

        if ($this->new_hero_promo_image) {
            $path = $this->new_hero_promo_image->store('homepage', 'public');
            $this->settings['hero_promo_image'] = $path;
        }

        Setting::updateOrCreate(
            ['key' => 'homepage_settings'],
            [
                'value' => $this->settings,
                'group' => 'homepage'
            ]
        );

        session()->flash('success', 'Les paramètres de la page d\'accueil ont été enregistrés avec succès !');

        $this->reset(['new_hero_image', 'new_hero_promo_image']);
    }

    public function render()
    {
        return view('livewire.admin.homepage-settings');
    }
}

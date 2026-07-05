@php
    $getHomepageImageUrl = function($path, $default = '') {
        if (empty($path)) return $default ? asset($default) : '';
        if (str_starts_with($path, 'http')) return $path;
        if (str_contains($path, 'homepage/')) {
            $cleanPath = ltrim(str_replace('storage/', '', $path), '/');
            return url('media/' . $cleanPath);
        }
        return asset($path);
    };
@endphp

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-0">Personnalisation de la page d'accueil</h4>
            <p class="text-muted small mb-0">Modifiez le contenu, les images et les couleurs de votre vitrine publique.</p>
        </div>
        <button wire:click="save" class="btn btn-primary d-flex align-items-center gap-2">
            <i class="bi bi-save"></i> Enregistrer les modifications
        </button>
    </div>

    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white border-bottom py-3">
            <ul class="nav nav-tabs card-header-tabs" id="settingsTab" role="tablist" wire:ignore>
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-semibold" id="colors-tab" data-bs-toggle="tab" data-bs-target="#colors" type="button" role="tab" aria-controls="colors" aria-selected="true">
                        <i class="bi bi-palette me-2"></i>En-tête & Thème
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold" id="hero-tab" data-bs-toggle="tab" data-bs-target="#hero" type="button" role="tab" aria-controls="hero" aria-selected="false">
                        <i class="bi bi-laptop me-2"></i>Bannière Hero & Stats
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold" id="promo-tab" data-bs-toggle="tab" data-bs-target="#promo" type="button" role="tab" aria-controls="promo" aria-selected="false">
                        <i class="bi bi-card-image me-2"></i>Carte Promo
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold" id="features-tab" data-bs-toggle="tab" data-bs-target="#features" type="button" role="tab" aria-controls="features" aria-selected="false">
                        <i class="bi bi-list-check me-2"></i>Fonctions & Catalogue
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold" id="garanties-tab" data-bs-toggle="tab" data-bs-target="#garanties" type="button" role="tab" aria-controls="garanties" aria-selected="false">
                        <i class="bi bi-shield-check me-2"></i>Garanties (Atouts)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-semibold" id="footer-tab" data-bs-toggle="tab" data-bs-target="#footer" type="button" role="tab" aria-controls="footer" aria-selected="false">
                        <i class="bi bi-chat-left-text me-2"></i>Contact & Pied
                    </button>
                </li>
            </ul>
        </div>

        <div class="card-body p-4">
            <div class="tab-content" id="settingsTabContent">
                
                <!-- TABS 1: EN-TÊTE & COULEURS -->
                <div class="tab-pane fade show active" id="colors" role="tabpanel" aria-labelledby="colors-tab" wire:ignore.self>
                    <h5 class="fw-bold mb-4 text-primary">Couleurs de la marque & Styles</h5>
                    <div class="row g-4 mb-4">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Couleur Primaire (Thème principal)</label>
                            <input type="color" class="form-control form-control-color w-100" wire:model="settings.primary_color">
                            <small class="text-muted">Utilisée pour les boutons principaux, badges, icônes...</small>
                            @error('settings.primary_color') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Couleur Secondaire (Sections sombres)</label>
                            <input type="color" class="form-control form-control-color w-100" wire:model="settings.secondary_color">
                            <small class="text-muted">Utilisée pour les arrières-plans des sections Hero et Contact.</small>
                            @error('settings.secondary_color') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Couleur Fond En-tête</label>
                            <input type="color" class="form-control form-control-color w-100" wire:model="settings.header_bg_color">
                            <small class="text-muted">Arrière-plan de la barre supérieure (Header).</small>
                            @error('settings.header_bg_color') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Couleur Texte En-tête</label>
                            <input type="color" class="form-control form-control-color w-100" wire:model="settings.header_text_color">
                            <small class="text-muted">Couleur du texte et des liens de navigation.</small>
                            @error('settings.header_text_color') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5 class="fw-bold mb-4 text-primary">Branding de l'en-tête (Header)</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Initiales du Logo (ex: IP)</label>
                            <input type="text" class="form-control" wire:model="settings.header_logo_text">
                            @error('settings.header_logo_text') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Titre du Logo / Site</label>
                            <input type="text" class="form-control" wire:model="settings.header_title">
                            @error('settings.header_title') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Slogan de l'en-tête</label>
                            <input type="text" class="form-control" wire:model="settings.header_subtitle">
                            @error('settings.header_subtitle') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3">Libellés du menu de navigation</h6>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label">Lien Accueil</label>
                            <input type="text" class="form-control" wire:model="settings.header_nav_home">
                            @error('settings.header_nav_home') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Lien Parcelles</label>
                            <input type="text" class="form-control" wire:model="settings.header_nav_plots">
                            @error('settings.header_nav_plots') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Lien Garanties</label>
                            <input type="text" class="form-control" wire:model="settings.header_nav_features">
                            @error('settings.header_nav_features') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Lien Contact</label>
                            <input type="text" class="form-control" wire:model="settings.header_nav_contact">
                            @error('settings.header_nav_contact') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <!-- TABS 2: BANNÈRE HERO & STATS -->
                <div class="tab-pane fade" id="hero" role="tabpanel" aria-labelledby="hero-tab" wire:ignore.self>
                    <h5 class="fw-bold mb-4 text-primary">Contenu de la bannière principale (Hero)</h5>
                    
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Petit badge descriptif</label>
                        <input type="text" class="form-control" wire:model="settings.hero_badge">
                        @error('settings.hero_badge') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Titre Principal H1</label>
                        <textarea class="form-control" rows="2" wire:model="settings.hero_title"></textarea>
                        @error('settings.hero_title') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Texte de description</label>
                        <textarea class="form-control" rows="3" wire:model="settings.hero_description"></textarea>
                        @error('settings.hero_description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Bouton Principal - Texte</label>
                            <input type="text" class="form-control" wire:model="settings.hero_btn_primary_text">
                            @error('settings.hero_btn_primary_text') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Bouton Principal - Lien / Cible (ex: #parcelles)</label>
                            <input type="text" class="form-control" wire:model="settings.hero_btn_primary_url">
                            @error('settings.hero_btn_primary_url') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Bouton Secondaire - Texte</label>
                            <input type="text" class="form-control" wire:model="settings.hero_btn_secondary_text">
                            @error('settings.hero_btn_secondary_text') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Bouton Secondaire - Lien / Cible (ex: #contact)</label>
                            <input type="text" class="form-control" wire:model="settings.hero_btn_secondary_url">
                            @error('settings.hero_btn_secondary_url') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5 class="fw-bold mb-4 text-primary">Statistiques Hero</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="p-3 border rounded">
                                <label class="form-label fw-semibold">Statistique 1 - Nombre (ex: 120+)</label>
                                <input type="text" class="form-control mb-2" wire:model="settings.hero_stat1_number">
                                @error('settings.hero_stat1_number') <div class="text-danger small">{{ $message }}</div> @enderror
                                <label class="form-label">Libellé (ex: Lots suivis)</label>
                                <input type="text" class="form-control" wire:model="settings.hero_stat1_label">
                                @error('settings.hero_stat1_label') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded">
                                <label class="form-label fw-semibold">Statistique 2 - Nombre (ex: 0)</label>
                                <input type="text" class="form-control mb-2" wire:model="settings.hero_stat2_number">
                                @error('settings.hero_stat2_number') <div class="text-danger small">{{ $message }}</div> @enderror
                                <label class="form-label">Libellé (ex: Frais cachés)</label>
                                <input type="text" class="form-control" wire:model="settings.hero_stat2_label">
                                @error('settings.hero_stat2_label') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded">
                                <label class="form-label fw-semibold">Statistique 3 - Nombre (ex: 48h)</label>
                                <input type="text" class="form-control mb-2" wire:model="settings.hero_stat3_number">
                                @error('settings.hero_stat3_number') <div class="text-danger small">{{ $message }}</div> @enderror
                                <label class="form-label">Libellé (ex: Dossier prêt)</label>
                                <input type="text" class="form-control" wire:model="settings.hero_stat3_label">
                                @error('settings.hero_stat3_label') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5 class="fw-bold mb-3 text-primary">Image de fond Hero</h5>
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Télécharger une nouvelle image</label>
                            <input type="file" class="form-control" wire:model="new_hero_image">
                            <small class="text-muted d-block mt-1">Format recommandé : JPG/PNG de grande taille (1920x1080), max 4MB.</small>
                            <div wire:loading wire:target="new_hero_image" class="spinner-border spinner-border-sm text-primary mt-1" role="status">
                                <span class="visually-hidden">Téléchargement...</span>
                            </div>
                            @error('new_hero_image') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 text-center bg-light p-3 rounded">
                            <span class="d-block text-muted mb-2 small fw-semibold">Aperçu de l'image de fond</span>
                            @if ($new_hero_image)
                                <img src="{{ $new_hero_image->temporaryUrl() }}" class="img-fluid rounded border shadow-sm" style="max-height: 180px;">
                            @elseif (!empty($settings['hero_image']))
                                <img src="{{ $getHomepageImageUrl($settings['hero_image']) }}" class="img-fluid rounded border shadow-sm" style="max-height: 180px;">
                            @else
                                <div class="py-4 text-muted"><i class="bi bi-image fs-1 d-block mb-1"></i>Aucune image</div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- TABS 3: CARTE PROMO -->
                <div class="tab-pane fade" id="promo" role="tabpanel" aria-labelledby="promo-tab" wire:ignore.self>
                    <h5 class="fw-bold mb-4 text-primary">Configuration de la fiche de terrain en avant-plan</h5>
                    <p class="text-muted small">Cette carte s'affiche sur la droite de la bannière Hero pour illustrer un exemple de parcelle disponible.</p>
                    
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Référence / Badge</label>
                            <input type="text" class="form-control" wire:model="settings.hero_promo_badge">
                            @error('settings.hero_promo_badge') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Titre de la fiche</label>
                            <input type="text" class="form-control" wire:model="settings.hero_promo_title">
                            @error('settings.hero_promo_title') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Description brève</label>
                            <input type="text" class="form-control" wire:model="settings.hero_promo_description">
                            @error('settings.hero_promo_description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Valeur Surface</label>
                            <input type="text" class="form-control" wire:model="settings.hero_promo_surface">
                            @error('settings.hero_promo_surface') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Valeur Prix</label>
                            <input type="text" class="form-control" wire:model="settings.hero_promo_price">
                            @error('settings.hero_promo_price') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Valeur Statut</label>
                            <input type="text" class="form-control" wire:model="settings.hero_promo_status">
                            @error('settings.hero_promo_status') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold">Libellé Disponibilité (Badge vert)</label>
                            <input type="text" class="form-control" wire:model="settings.hero_promo_status_label">
                            @error('settings.hero_promo_status_label') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5 class="fw-bold mb-3 text-primary">Image de la parcelle promo</h5>
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Télécharger une nouvelle image</label>
                            <input type="file" class="form-control" wire:model="new_hero_promo_image">
                            <small class="text-muted d-block mt-1">Format recommandé : JPG/PNG carré ou paysage (600x400), max 4MB.</small>
                            <div wire:loading wire:target="new_hero_promo_image" class="spinner-border spinner-border-sm text-primary mt-1" role="status">
                                <span class="visually-hidden">Téléchargement...</span>
                            </div>
                            @error('new_hero_promo_image') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 text-center bg-light p-3 rounded">
                            <span class="d-block text-muted mb-2 small fw-semibold">Aperçu de la parcelle</span>
                            @if ($new_hero_promo_image)
                                <img src="{{ $new_hero_promo_image->temporaryUrl() }}" class="img-fluid rounded border shadow-sm" style="max-height: 180px;">
                            @elseif (!empty($settings['hero_promo_image']))
                                <img src="{{ $getHomepageImageUrl($settings['hero_promo_image']) }}" class="img-fluid rounded border shadow-sm" style="max-height: 180px;">
                            @else
                                <div class="py-4 text-muted"><i class="bi bi-image fs-1 d-block mb-1"></i>Aucune image</div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- TABS 4: FONCTIONS & CATALOGUE -->
                <div class="tab-pane fade" id="features" role="tabpanel" aria-labelledby="features-tab" wire:ignore.self>
                    <h5 class="fw-bold mb-4 text-primary">Points clés (Bandeau sous la bannière Hero)</h5>
                    <p class="text-muted small">Ce bandeau horizontal met en avant 4 arguments clés de votre plateforme de vente.</p>
                    
                    <div class="row g-3 mb-5">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Point Clé 1</label>
                            <input type="text" class="form-control" wire:model="settings.features.0">
                            @error('settings.features.0') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Point Clé 2</label>
                            <input type="text" class="form-control" wire:model="settings.features.1">
                            @error('settings.features.1') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Point Clé 3</label>
                            <input type="text" class="form-control" wire:model="settings.features.2">
                            @error('settings.features.2') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Point Clé 4</label>
                            <input type="text" class="form-control" wire:model="settings.features.3">
                            @error('settings.features.3') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5 class="fw-bold mb-4 text-primary">Section Catalogue (Affichage du listing Livewire)</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Badge de section</label>
                            <input type="text" class="form-control" wire:model="settings.catalogue_badge">
                            @error('settings.catalogue_badge') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Titre de section</label>
                            <input type="text" class="form-control" wire:model="settings.catalogue_title">
                            @error('settings.catalogue_title') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Texte explicatif / Sous-titre</label>
                            <textarea class="form-control" rows="3" wire:model="settings.catalogue_description"></textarea>
                            @error('settings.catalogue_description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <!-- TABS 5: GARANTIES -->
                <div class="tab-pane fade" id="garanties" role="tabpanel" aria-labelledby="garanties-tab" wire:ignore.self>
                    <h5 class="fw-bold mb-4 text-primary">En-tête de la section Garanties</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Badge de section (ex: Pourquoi ImmoPro)</label>
                            <input type="text" class="form-control" wire:model="settings.garanties_badge">
                            @error('settings.garanties_badge') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Titre de la section</label>
                            <input type="text" class="form-control" wire:model="settings.garanties_title">
                            @error('settings.garanties_title') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Description générale de la section</label>
                            <textarea class="form-control" rows="2" wire:model="settings.garanties_description"></textarea>
                            @error('settings.garanties_description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5 class="fw-bold mb-4 text-primary">Les 4 Fiches / Cartes atouts</h5>
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light">
                                <label class="form-label fw-bold text-teal-800">Atout 1 - Titre</label>
                                <input type="text" class="form-control mb-2" wire:model="settings.garanties_items.0.title">
                                @error('settings.garanties_items.0.title') <div class="text-danger small">{{ $message }}</div> @enderror
                                <label class="form-label">Description</label>
                                <textarea class="form-control" rows="2" wire:model="settings.garanties_items.0.description"></textarea>
                                @error('settings.garanties_items.0.description') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light">
                                <label class="form-label fw-bold text-teal-800">Atout 2 - Titre</label>
                                <input type="text" class="form-control mb-2" wire:model="settings.garanties_items.1.title">
                                @error('settings.garanties_items.1.title') <div class="text-danger small">{{ $message }}</div> @enderror
                                <label class="form-label">Description</label>
                                <textarea class="form-control" rows="2" wire:model="settings.garanties_items.1.description"></textarea>
                                @error('settings.garanties_items.1.description') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light">
                                <label class="form-label fw-bold text-teal-800">Atout 3 - Titre</label>
                                <input type="text" class="form-control mb-2" wire:model="settings.garanties_items.2.title">
                                @error('settings.garanties_items.2.title') <div class="text-danger small">{{ $message }}</div> @enderror
                                <label class="form-label">Description</label>
                                <textarea class="form-control" rows="2" wire:model="settings.garanties_items.2.description"></textarea>
                                @error('settings.garanties_items.2.description') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 border rounded bg-light">
                                <label class="form-label fw-bold text-teal-800">Atout 4 - Titre</label>
                                <input type="text" class="form-control mb-2" wire:model="settings.garanties_items.3.title">
                                @error('settings.garanties_items.3.title') <div class="text-danger small">{{ $message }}</div> @enderror
                                <label class="form-label">Description</label>
                                <textarea class="form-control" rows="2" wire:model="settings.garanties_items.3.description"></textarea>
                                @error('settings.garanties_items.3.description') <div class="text-danger small">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TABS 6: CONTACT & PIED DE PAGE -->
                <div class="tab-pane fade" id="footer" role="tabpanel" aria-labelledby="footer-tab" wire:ignore.self>
                    <h5 class="fw-bold mb-4 text-primary">Section Contact</h5>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Badge de section</label>
                            <input type="text" class="form-control" wire:model="settings.contact_badge">
                            @error('settings.contact_badge') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Titre de la section</label>
                            <input type="text" class="form-control" wire:model="settings.contact_title">
                            @error('settings.contact_title') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label fw-semibold">Texte de description</label>
                            <textarea class="form-control" rows="2" wire:model="settings.contact_description"></textarea>
                            @error('settings.contact_description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Adresse physique</label>
                            <input type="text" class="form-control" wire:model="settings.contact_address">
                            @error('settings.contact_address') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Téléphone de contact</label>
                            <input type="text" class="form-control" wire:model="settings.contact_phone">
                            @error('settings.contact_phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Email de contact</label>
                            <input type="email" class="form-control" wire:model="settings.contact_email">
                            @error('settings.contact_email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <hr class="my-4">

                    <h5 class="fw-bold mb-4 text-primary">Couleurs & Textes du Pied de Page (Footer)</h5>
                    
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Couleur Fond Footer</label>
                            <input type="color" class="form-control form-control-color w-100" wire:model="settings.footer_bg_color">
                            @error('settings.footer_bg_color') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Couleur Texte Footer</label>
                            <input type="color" class="form-control form-control-color w-100" wire:model="settings.footer_text_color">
                            @error('settings.footer_text_color') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Initiales du Logo Footer</label>
                            <input type="text" class="form-control" wire:model="settings.footer_logo_text">
                            @error('settings.footer_logo_text') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-8">
                            <label class="form-label fw-semibold">Titre du Logo Footer</label>
                            <input type="text" class="form-control" wire:model="settings.footer_title">
                            @error('settings.footer_title') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold">Description brève du Footer</label>
                            <textarea class="form-control" rows="2" wire:model="settings.footer_description"></textarea>
                            @error('settings.footer_description') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Adresse de l'agence (Footer)</label>
                            <input type="text" class="form-control" wire:model="settings.footer_address">
                            @error('settings.footer_address') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Téléphone de l'agence (Footer)</label>
                            <input type="text" class="form-control" wire:model="settings.footer_phone">
                            @error('settings.footer_phone') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Email de l'agence (Footer)</label>
                            <input type="email" class="form-control" wire:model="settings.footer_email">
                            @error('settings.footer_email') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Texte du Copyright (sans le symbole &copy; et l'année)</label>
                        <input type="text" class="form-control" wire:model="settings.footer_copyright">
                        @error('settings.footer_copyright') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

            </div>
        </div>

        <div class="card-footer bg-light d-flex justify-content-end py-3 px-4">
            <button wire:click="save" class="btn btn-primary d-flex align-items-center gap-2">
                <i class="bi bi-save"></i> Enregistrer les modifications
            </button>
        </div>
    </div>
</div>

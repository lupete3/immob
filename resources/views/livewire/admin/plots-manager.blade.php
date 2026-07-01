<div class="space-y-6">

    <!-- Flash message -->
    @if (session()->has('success'))
        <div class="p-4 mb-4 rounded-xl bg-emerald-500/10 border border-emerald-500/25 text-emerald-600 dark:text-emerald-400 text-sm font-semibold flex items-center gap-3">
            <span>✅</span>
            <span>{{ session('success') }}</span>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="p-4 mb-4 rounded-xl bg-red-500/10 border border-red-500/25 text-red-600 dark:text-red-400 text-sm font-semibold flex items-center gap-3">
            <span>❌</span>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Header Section -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-slate-800 dark:text-white">🏞️ Gestion du Parc Foncier (Parcelles)</h1>
            <p class="text-sm text-slate-500 dark:text-slate-400">Enregistrez, modifiez et visualisez l'état et la disponibilité de vos parcelles.</p>
        </div>
        <button wire:click="createPlot" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-sm font-bold shadow-md hover:shadow-emerald-500/20 hover:scale-[1.02] transition-all duration-200 cursor-pointer">
            ➕ Ajouter une Parcelle
        </button>
    </div>

    <!-- Filters Bar -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl p-5 shadow-xs grid grid-cols-1 md:grid-cols-3 gap-4">
        
        <!-- Recherche par référence -->
        <div class="relative">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Rechercher par référence..." class="w-full text-sm px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
        </div>

        <!-- Filtrer par statut -->
        <select wire:model.live="filterStatus" class="text-sm px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
            <option value="">Tous les statuts</option>
            <option value="disponible">Disponible</option>
            <option value="reservee">Réservée</option>
            <option value="vendue">Vendue</option>
        </select>

        <!-- Filtrer par localisation -->
        <select wire:model.live="filterLocation" class="text-sm px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
            <option value="">Toutes les localisations</option>
            @foreach($locations as $loc)
                <option value="{{ $loc }}">{{ $loc }}</option>
            @endforeach
        </select>

    </div>

    <!-- Data Table -->
    <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-2xl shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-slate-850 bg-slate-50 dark:bg-slate-950/50 text-xs font-bold text-slate-550 dark:text-slate-450 uppercase tracking-wider">
                        <th class="py-4 px-6">Référence</th>
                        <th class="py-4 px-6">Photo</th>
                        <th class="py-4 px-6">Localisation</th>
                        <th class="py-4 px-6">Superficie (m²)</th>
                        <th class="py-4 px-6">Prix (USD)</th>
                        <th class="py-4 px-6">Coordonnées GPS</th>
                        <th class="py-4 px-6">Statut</th>
                        <th class="py-4 px-6 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-850 text-sm">
                    @forelse($plots as $plot)
                        @php
                            $firstImage = $plot->images[0] ?? null;
                            $firstImageUrl = $firstImage
                                ? (str_starts_with($firstImage, 'http') ? $firstImage : url('media/' . ltrim($firstImage, '/')))
                                : null;
                        @endphp
                        <tr class="hover:bg-slate-50/50 dark:hover:bg-slate-950/20 transition-all duration-150">
                            <!-- Ref -->
                            <td class="py-4 px-6 font-bold text-slate-800 dark:text-white">{{ $plot->reference }}</td>
                            <!-- Photo -->
                            <td class="py-4 px-6">
                                @if($firstImageUrl)
                                    <img src="{{ $firstImageUrl }}" alt="Parcelle {{ $plot->reference }}" class="h-14 w-20 rounded-xl object-cover border border-slate-200">
                                @else
                                    <div class="h-14 w-20 rounded-xl border border-dashed border-slate-300 bg-slate-50 flex items-center justify-center text-[10px] font-bold text-slate-400 text-center">
                                        Aucune photo
                                    </div>
                                @endif
                            </td>
                            <!-- Loc -->
                            <td class="py-4 px-6 text-slate-500 dark:text-slate-400">{{ $plot->location }}</td>
                            <!-- Surface -->
                            <td class="py-4 px-6 font-semibold">{{ number_format($plot->surface, 0) }} m²</td>
                            <!-- Price -->
                            <td class="py-4 px-6 font-extrabold text-slate-900 dark:text-white">
                                {{ number_format($plot->price, 2) }}
                            </td>
                            <!-- GPS -->
                            <td class="py-4 px-6 text-xs text-slate-400 font-mono">
                                @if($plot->latitude && $plot->longitude)
                                    📍 {{ number_format($plot->latitude, 4) }}, {{ number_format($plot->longitude, 4) }}
                                @else
                                    <span class="text-slate-350 dark:text-slate-600">Non défini</span>
                                @endif
                            </td>
                            <!-- Status -->
                            <td class="py-4 px-6">
                                @if($plot->status === 'disponible')
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-500/10 text-emerald-600">Disponible</span>
                                @elseif($plot->status === 'reservee')
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-amber-500/10 text-amber-600">Réservée</span>
                                @else
                                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-bold bg-rose-500/10 text-rose-600">Vendue</span>
                                @endif
                            </td>
                            <!-- Actions -->
                            <td class="py-4 px-6 text-right space-x-2">
                                <button wire:click="editPlot({{ $plot->id }})" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-emerald-500 hover:text-white dark:bg-slate-800 text-xs font-bold transition-all duration-150 cursor-pointer">
                                    Edit
                                </button>
                                @if(auth()->user()->isProprietaire())
                                    <button wire:click="confirmDelete({{ $plot->id }})" class="px-3 py-1.5 rounded-lg bg-rose-500/10 hover:bg-rose-550 hover:text-white text-rose-600 text-xs font-bold transition-all duration-150 cursor-pointer">
                                        Delete
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-10 text-center text-slate-400">Aucune parcelle trouvée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($plots->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 dark:border-slate-850">
                {{ $plots->links() }}
            </div>
        @endif
    </div>

    <!-- Modale d'Ajout / Édition (Formulaire) -->
    @if($showFormModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs transition-opacity duration-300">
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl w-full max-w-2xl overflow-hidden shadow-2xl animate-in fade-in zoom-in-95 duration-200 flex flex-col max-h-[90vh]">
                
                <!-- Modal Header -->
                <div class="p-6 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-white">
                        {{ $editingPlot ? '📝 Modifier la Parcelle' : '🏞️ Ajouter une Parcelle' }}
                    </h3>
                    <button wire:click="resetForm" class="text-slate-450 hover:text-slate-650 cursor-pointer text-xl">✕</button>
                </div>

                <!-- Modal Body (Scrollable) -->
                <div class="p-6 overflow-y-auto space-y-4 flex-grow">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Référence -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Référence</label>
                            <input wire:model="reference" type="text" placeholder="Ex: PARC-001" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('reference') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-slate-50 dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                            @error('reference') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <!-- Localisation -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Localisation</label>
                            <input wire:model="location" type="text" placeholder="Ex: Himbi, Goma" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('location') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-slate-50 dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                            @error('location') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Superficie -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Superficie (m²)</label>
                            <input wire:model="surface" type="number" placeholder="Ex: 350" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('surface') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-slate-50 dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                            @error('surface') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>

                        <!-- Prix -->
                        <div class="space-y-1.5">
                            <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Prix de catalogue (USD)</label>
                            <input wire:model="price" type="number" placeholder="Ex: 15000" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('price') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-slate-50 dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                            @error('price') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div x-data="plotLocationPicker(@entangle('latitude').live, @entangle('longitude').live)" x-init="init()" class="space-y-3">
                        <div class="flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
                            <div>
                                <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Coordonnees GPS</label>
                                <p class="text-xs text-slate-400">Cliquez sur la carte pour placer la parcelle. Les champs restent modifiables si besoin.</p>
                            </div>
                            <button type="button" x-on:click="useGomaCenter()" class="self-start rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-bold text-slate-600 hover:bg-slate-50">
                                Centrer sur Goma
                            </button>
                        </div>

                        <div wire:ignore class="h-72 overflow-hidden rounded-2xl border border-slate-200 bg-slate-100">
                            <div x-ref="map" class="h-full w-full"></div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- Latitude -->
                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Latitude GPS (optionnel)</label>
                                <input wire:model.live="latitude" x-model="latitude" type="text" placeholder="Ex: -1.6705" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('latitude') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-slate-50 dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                                @error('latitude') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>

                            <!-- Longitude -->
                            <div class="space-y-1.5">
                                <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Longitude GPS (optionnel)</label>
                                <input wire:model.live="longitude" x-model="longitude" type="text" placeholder="Ex: 29.2285" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('longitude') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-slate-50 dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                                @error('longitude') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Statut -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Statut</label>
                        <select wire:model="status" class="w-full text-sm px-4 py-2.5 rounded-xl border @error('status') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-slate-50 dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200">
                            <option value="disponible">Disponible</option>
                            <option value="reservee">Réservée</option>
                            <option value="vendue">Vendue</option>
                        </select>
                        @error('status') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <!-- Description -->
                    <div class="space-y-1.5">
                        <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Description Complète</label>
                        <textarea wire:model="description" rows="3" placeholder="Décrivez la parcelle..." class="w-full text-sm px-4 py-2.5 rounded-xl border @error('description') border-red-500 @else border-slate-200 dark:border-slate-800 @enderror bg-slate-50 dark:bg-slate-950 focus:ring-2 focus:ring-emerald-500 focus:outline-none transition-all duration-200 resize-none"></textarea>
                        @error('description') <span class="text-xs text-red-500">{{ $message }}</span> @enderror
                    </div>

                    <!-- Image Upload Gallery -->
                    <div class="space-y-3">
                        <label class="text-xs font-bold text-slate-500 dark:text-slate-400">Photos de la parcelle</label>
                        
                        <!-- File Input -->
                        <div class="border-2 border-dashed border-slate-250 dark:border-slate-800 rounded-2xl p-6 text-center bg-slate-50 dark:bg-slate-950/30">
                            <input type="file" wire:model="newImages" multiple accept="image/*" class="hidden" id="plot-images-uploader">
                            <label for="plot-images-uploader" class="cursor-pointer space-y-2 block">
                                <span class="text-3xl block">📸</span>
                                <span class="text-sm font-bold text-emerald-500 hover:text-emerald-650 block">Téléverser des photos</span>
                                <span class="text-xs text-slate-400 block">PNG, JPG ou JPEG jusqu'à 4 Mo par fichier.</span>
                            </label>
                        </div>
                        @error('newImages.*') <span class="text-xs text-red-500">{{ $message }}</span> @enderror

                        <!-- Image Preview lists -->
                        @if(!empty($existingImages) || !empty($newImages))
                            <div class="grid grid-cols-4 gap-4 pt-2">
                                <!-- Existing Images -->
                                @foreach($existingImages as $idx => $path)
                                    @php
                                        $existingImageUrl = str_starts_with($path, 'http') ? $path : url('media/' . ltrim($path, '/'));
                                    @endphp
                                    <div class="relative h-20 rounded-xl overflow-hidden border border-slate-200 shadow-xs group">
                                        <img src="{{ $existingImageUrl }}" class="w-full h-full object-cover">
                                        <button type="button" wire:click="removeExistingImage({{ $idx }})" class="absolute top-1 right-1 bg-red-500 text-white rounded-full w-5 h-5 flex items-center justify-center text-xs opacity-80 hover:opacity-100 cursor-pointer">✕</button>
                                    </div>
                                @endforeach

                                <!-- Temporary uploads previews -->
                                @foreach($newImages as $temp)
                                    @if($temp)
                                        <div class="relative h-20 rounded-xl overflow-hidden border border-slate-200 shadow-xs">
                                            <img src="{{ $temp->temporaryUrl() }}" class="w-full h-full object-cover filter brightness-75">
                                            <span class="absolute bottom-1 right-1 bg-emerald-500 text-white rounded-full px-1 text-[9px] uppercase font-extrabold">Nouveau</span>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    </div>

                </div>

                <!-- Modal Footer -->
                <div class="p-6 border-t border-slate-100 dark:border-slate-800 bg-slate-50 dark:bg-slate-950/20 flex justify-end gap-3">
                    <button type="button" wire:click="resetForm" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 text-sm font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors duration-150 cursor-pointer">
                        Annuler
                    </button>
                    <button type="button" wire:click="savePlot" wire:loading.attr="disabled" wire:target="savePlot" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 text-white text-sm font-bold shadow-md hover:shadow-emerald-500/20 transition-all duration-150 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed">
                        <span wire:loading.remove wire:target="savePlot">{{ $editingPlot ? 'Enregistrer les modifications' : 'Créer la parcelle' }}</span>
                        <span wire:loading wire:target="savePlot" class="inline-flex items-center gap-2">
                            <span class="inline-block h-4 w-4 rounded-full border-2 border-white/40 border-t-white animate-spin"></span>
                            Traitement...
                        </span>
                    </button>
                </div>

            </div>
        </div>
    @endif

    <!-- Modale de Confirmation de Suppression -->
    @if($showDeleteModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-xs">
            <div class="bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 rounded-3xl w-full max-w-md overflow-hidden shadow-2xl p-6 space-y-6 animate-in fade-in zoom-in-95 duration-150">
                <div class="text-center space-y-3">
                    <span class="text-4xl block">⚠️</span>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white">Confirmer la suppression</h3>
                    <p class="text-sm text-slate-550 dark:text-slate-400">
                        Êtes-vous sûr de vouloir supprimer définitivement cette parcelle ? Cette action est irréversible et supprimera également toutes les images associées.
                    </p>
                </div>
                <div class="flex justify-center gap-3">
                    <button type="button" wire:click="$set('showDeleteModal', false)" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-800 text-sm font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition-colors duration-150 cursor-pointer">
                        Annuler
                    </button>
                    <button type="button" wire:click="deletePlot" wire:loading.attr="disabled" wire:target="deletePlot" style="background-color: #dc2626; color: #ffffff;" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-sm font-bold transition-all duration-150 cursor-pointer disabled:opacity-60 disabled:cursor-not-allowed hover:opacity-90">
                        <span wire:loading.remove wire:target="deletePlot">Supprimer définitivement</span>
                        <span wire:loading wire:target="deletePlot" class="inline-flex items-center gap-2">
                            <span class="inline-block h-4 w-4 rounded-full border-2 border-white/40 border-t-white animate-spin"></span>
                            Suppression...
                        </span>
                    </button>
                </div>
            </div>
        </div>
    @endif

    @once
        @push('styles')
            <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
        @endpush

        @push('scripts')
            <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
            <script>
                window.plotLocationPicker = function (latitude, longitude) {
                    return {
                        latitude,
                        longitude,
                        map: null,
                        marker: null,
                        defaultCenter: [-1.6705, 29.2285],
                        init() {
                            this.waitForLeaflet(() => {
                                const center = this.currentPoint() ?? this.defaultCenter;

                                this.map = L.map(this.$refs.map).setView(center, 14);
                                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                                    maxZoom: 19,
                                    attribution: '&copy; OpenStreetMap contributors'
                                }).addTo(this.map);

                                if (this.currentPoint()) {
                                    this.placeMarker(center);
                                }

                                this.map.on('click', (event) => {
                                    this.latitude = event.latlng.lat.toFixed(7);
                                    this.longitude = event.latlng.lng.toFixed(7);
                                    this.placeMarker([event.latlng.lat, event.latlng.lng]);
                                });

                                this.$watch('latitude', () => this.syncMarkerFromFields());
                                this.$watch('longitude', () => this.syncMarkerFromFields());

                                setTimeout(() => this.map.invalidateSize(), 150);
                            });
                        },
                        waitForLeaflet(callback) {
                            if (window.L) {
                                callback();
                                return;
                            }

                            setTimeout(() => this.waitForLeaflet(callback), 100);
                        },
                        currentPoint() {
                            const lat = parseFloat(this.latitude);
                            const lng = parseFloat(this.longitude);

                            if (Number.isFinite(lat) && Number.isFinite(lng)) {
                                return [lat, lng];
                            }

                            return null;
                        },
                        placeMarker(point) {
                            if (!this.marker) {
                                this.marker = L.marker(point, { draggable: true }).addTo(this.map);
                                this.marker.on('dragend', (event) => {
                                    const position = event.target.getLatLng();
                                    this.latitude = position.lat.toFixed(7);
                                    this.longitude = position.lng.toFixed(7);
                                });
                            } else {
                                this.marker.setLatLng(point);
                            }
                        },
                        syncMarkerFromFields() {
                            const point = this.currentPoint();

                            if (point && this.map) {
                                this.placeMarker(point);
                            }
                        },
                        useGomaCenter() {
                            if (!this.map) {
                                return;
                            }

                            this.map.setView(this.defaultCenter, 14);
                        }
                    };
                };
            </script>
        @endpush
    @endonce

</div>

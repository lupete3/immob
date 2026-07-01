<?php

namespace App\Livewire\Admin;

use App\Models\Plot;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class PlotsManager extends Component
{
    use WithPagination, WithFileUploads;

    // Champs du formulaire
    public ?Plot $editingPlot = null;
    public string $reference = '';
    public string $location = '';
    public string $surface = '';
    public string $price = '';
    public string $latitude = '';
    public string $longitude = '';
    public string $description = '';
    public string $status = 'disponible';
    
    // Téléversement d'images multiples
    public $newImages = [];
    public array $existingImages = [];

    // Filtres
    public string $filterStatus = '';
    public string $filterLocation = '';
    public string $search = '';

    // Modales
    public bool $showFormModal = false;
    public bool $showDeleteModal = false;
    public ?int $plotIdToDelete = null;

    protected $rules = [
        'reference' => 'required|string|max:50',
        'location' => 'required|string|max:100',
        'surface' => 'required|numeric|min:1',
        'price' => 'required|numeric|min:0',
        'latitude' => 'nullable|numeric|between:-90,90',
        'longitude' => 'nullable|numeric|between:-180,180',
        'description' => 'nullable|string|max:1000',
        'status' => 'required|in:disponible,reservee,vendue',
        'newImages.*' => 'nullable|image|max:4096', // Max 4Mo
    ];

    public function updating($name)
    {
        if (in_array($name, ['filterStatus', 'filterLocation', 'search'])) {
            $this->resetPage();
        }
    }

    public function createPlot()
    {
        $this->resetForm();
        // Générer une référence automatique sympa
        $count = Plot::where('agency_id', auth()->user()->agency_id)->count() + 1;
        $this->reference = 'PARC-' . strtoupper(substr(auth()->user()->agency->name ?? 'IMM', 0, 3)) . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);
        $this->showFormModal = true;
    }

    public function editPlot(int $id)
    {
        $this->resetForm();
        $plot = Plot::where('agency_id', auth()->user()->agency_id)->findOrFail($id);
        $this->editingPlot = $plot;
        
        $this->reference = $plot->reference;
        $this->location = $plot->location;
        $this->surface = (string) $plot->surface;
        $this->price = (string) $plot->price;
        $this->latitude = $plot->latitude ? (string) $plot->latitude : '';
        $this->longitude = $plot->longitude ? (string) $plot->longitude : '';
        $this->status = $plot->status;
        $this->description = $plot->description ?? '';
        $this->existingImages = $plot->images ?? [];

        $this->showFormModal = true;
    }

    public function savePlot()
    {
        $this->validate();

        // Si c'est une création, valider que la référence est unique pour cette agence
        $uniqueRule = Plot::where('agency_id', auth()->user()->agency_id)
            ->where('reference', $this->reference)
            ->when($this->editingPlot, fn($q) => $q->where('id', '!=', $this->editingPlot->id))
            ->exists();

        if ($uniqueRule) {
            $this->addError('reference', 'Cette référence existe déjà dans votre agence.');
            return;
        }

        $imagePaths = $this->existingImages;

        // Gérer l'upload des nouvelles images
        if (!empty($this->newImages)) {
            foreach ($this->newImages as $img) {
                $imagePaths[] = $img->store('plots', 'public');
            }
        }

        $data = [
            'agency_id' => auth()->user()->agency_id,
            'reference' => $this->reference,
            'location' => $this->location,
            'surface' => $this->surface,
            'price' => $this->price,
            'latitude' => $this->latitude ?: null,
            'longitude' => $this->longitude ?: null,
            'status' => $this->status,
            'description' => $this->description,
            'images' => $imagePaths,
        ];

        if ($this->editingPlot) {
            $this->editingPlot->update($data);
            session()->flash('success', 'La parcelle a été mise à jour avec succès.');
        } else {
            Plot::create($data);
            session()->flash('success', 'La parcelle a été créée avec succès.');
        }

        $this->showFormModal = false;
        $this->resetForm();
    }

    public function removeExistingImage(int $index)
    {
        if (isset($this->existingImages[$index])) {
            // Supprimer physiquement le fichier
            Storage::disk('public')->delete($this->existingImages[$index]);
            unset($this->existingImages[$index]);
            $this->existingImages = array_values($this->existingImages);

            if ($this->editingPlot) {
                $this->editingPlot->update(['images' => $this->existingImages]);
            }
        }
    }

    public function confirmDelete(int $id)
    {
        // Seul le propriétaire (Admin) peut supprimer
        if (!auth()->user()->isProprietaire()) {
            session()->flash('error', 'Action non autorisée. Seul le propriétaire peut supprimer une parcelle.');
            return;
        }

        $plot = Plot::where('agency_id', auth()->user()->agency_id)->findOrFail($id);
        
        // Vérifier si la parcelle a des ventes
        if ($plot->sales()->where('status', '!=', 'annulee')->exists()) {
            session()->flash('error', 'Impossible de supprimer cette parcelle car elle fait l\'objet d\'une vente active.');
            return;
        }

        $this->plotIdToDelete = $id;
        $this->showDeleteModal = true;
    }

    public function deletePlot()
    {
        if ($this->plotIdToDelete) {
            $plot = Plot::where('agency_id', auth()->user()->agency_id)->findOrFail($this->plotIdToDelete);
            
            // Supprimer les images stockées
            if (!empty($plot->images)) {
                foreach ($plot->images as $img) {
                    Storage::disk('public')->delete($img);
                }
            }

            $plot->delete();
            session()->flash('success', 'La parcelle a été supprimée avec succès.');
        }

        $this->showDeleteModal = false;
        $this->plotIdToDelete = null;
    }

    public function resetForm()
    {
        $this->reset([
            'editingPlot', 'reference', 'location', 'surface', 'price', 
            'latitude', 'longitude', 'description', 'status', 
            'newImages', 'existingImages', 'plotIdToDelete', 'showFormModal'
        ]);
        $this->resetValidation();
    }

    public function render()
    {
        $plots = Plot::where('agency_id', auth()->user()->agency_id)
            ->when($this->filterStatus, fn($q) => $q->where('status', $this->filterStatus))
            ->when($this->filterLocation, fn($q) => $q->where('location', 'like', '%' . $this->filterLocation . '%'))
            ->when($this->search, fn($q) => $q->where('reference', 'like', '%' . $this->search . '%'))
            ->latest()
            ->paginate(10);

        // Obtenir toutes les localisations distinctes pour le filtrage
        $locations = Plot::where('agency_id', auth()->user()->agency_id)
            ->distinct()
            ->pluck('location');

        return view('livewire.admin.plots-manager', compact('plots', 'locations'));
    }
}

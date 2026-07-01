<?php

namespace App\Livewire\Showcase;

use App\Models\Plot;
use Livewire\Component;
use Livewire\WithPagination;

class ShowcasePlots extends Component
{
    use WithPagination;

    public string $searchLocation = '';
    public string $maxPrice = '';
    public string $minSurface = '';
    public string $maxSurface = '';

    protected $queryString = [
        'searchLocation' => ['except' => ''],
        'maxPrice' => ['except' => ''],
        'minSurface' => ['except' => ''],
        'maxSurface' => ['except' => ''],
    ];

    public function updating($name)
    {
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset(['searchLocation', 'maxPrice', 'minSurface', 'maxSurface']);
    }

    public function render()
    {
        $plots = Plot::disponible()
            ->when($this->searchLocation, function ($query) {
                $query->where('location', 'like', '%' . $this->searchLocation . '%');
            })
            ->when($this->maxPrice, function ($query) {
                $query->where('price', '<=', $this->maxPrice);
            })
            ->when($this->minSurface, function ($query) {
                $query->where('surface', '>=', $this->minSurface);
            })
            ->when($this->maxSurface, function ($query) {
                $query->where('surface', '<=', $this->maxSurface);
            })
            ->latest()
            ->paginate(6);

        return view('livewire.showcase.showcase-plots', compact('plots'));
    }
}

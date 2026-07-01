<?php

namespace App\Livewire\Showcase;

use App\Models\ContactMessage;
use App\Models\Plot;
use Livewire\Component;

class ContactForm extends Component
{
    public string $name = '';
    public string $email = '';
    public string $phone = '';
    public string $subject = '';
    public string $message = '';
    public string $plot_reference = '';
    public ?int $plotId = null;
    public ?int $agencyId = null;

    protected array $rules = [
        'name' => 'required|string|min:3|max:100',
        'email' => 'required|email|max:100',
        'phone' => 'required|string|max:20',
        'subject' => 'required|string|max:100',
        'message' => 'required|string|min:10|max:1000',
        'plot_reference' => 'nullable|string|max:50',
    ];

    public function mount(?string $plotReference = null)
    {
        if ($plotReference) {
            $this->plot_reference = $plotReference;
            $this->subject = 'Demande d\'informations pour la parcelle ' . $plotReference;

            $plot = Plot::where('reference', $plotReference)->first();
            $this->plotId = $plot?->id;
            $this->agencyId = $plot?->agency_id;
        }
    }

    public function submit()
    {
        $this->validate();

        ContactMessage::create([
            'agency_id' => $this->agencyId,
            'plot_id' => $this->plotId,
            'plot_reference' => $this->plot_reference ?: null,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'subject' => $this->subject,
            'message' => $this->message,
            'source' => $this->plot_reference ? 'plot_page' : 'welcome',
        ]);
        
        session()->flash('success', 'Votre message a bien été envoyé ! Notre équipe immobilière vous contactera dans les plus brefs délais.');
        
        $this->reset(['name', 'email', 'phone', 'subject', 'message']);

        if ($this->plot_reference) {
            $this->subject = 'Demande d\'informations pour la parcelle ' . $this->plot_reference;
        }
    }

    public function render()
    {
        return view('livewire.showcase.contact-form');
    }
}

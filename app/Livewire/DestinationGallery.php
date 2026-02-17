<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Destination;

class DestinationGallery extends Component
{
    public $destinations;

    public function mount($limit = 6)
    {
        // Fetch latest destinations with images
        $this->destinations = Destination::latest()->take($limit)->get();
    }

    public function render()
    {
        return view('livewire.destination-gallery');
    }
}
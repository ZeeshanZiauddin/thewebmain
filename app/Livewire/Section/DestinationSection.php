<?php

namespace App\Livewire\Section;

use Livewire\Component;

class DestinationSection extends Component
{
    public $activeFilter = 'all';

    public $siteCurrency = '$';

    public function mount()
    {
        $this->siteCurrency = db_config('website.site.currency');
    }
    public $destinations = [
        [
            'name' => 'Santorini',
            'type' => 'beach',
            'tagline' => 'Aegean Blue',
            'desc' => 'Sunset sails, cliffside stays, slow mornings.',
            'price' => 1120,
            'img' => 'https://images.unsplash.com/photo-1504512485720-7d83a16ee930?auto=format&fit=crop&q=80&w=1200',
            'btn_text' => 'View trip',
            'btn_type' => 'primary',
        ],
        [
            'name' => 'Tokyo',
            'type' => 'city',
            'tagline' => 'Neon Nights',
            'desc' => 'Food trails, design districts, quiet temples.',
            'price' => 1640,
            'img' => 'https://images.unsplash.com/photo-1549692520-acc6669e2f0c?auto=format&fit=crop&q=80&w=1200',
            'btn_text' => 'Watch prices',
            'btn_type' => 'secondary',
        ],
        [
            'name' => 'Patagonia',
            'type' => 'mountain',
            'tagline' => 'Wild Green',
            'desc' => 'Hikes, glaciers, and wind-in-your-hair views.',
            'price' => 2090,
            'img' => 'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&q=80&w=1200',
            'btn_text' => 'View trip',
            'btn_type' => 'primary',
        ],
        [
            'name' => 'Marrakech',
            'type' => 'city',
            'tagline' => 'Spice Gold',
            'desc' => 'Souks, riads, rooftop tea at golden hour.',
            'price' => 980,
            'img' => 'https://images.unsplash.com/photo-1524492412937-b28074a5d7da?auto=format&fit=crop&q=80&w=1200',
            'btn_text' => 'Build itinerary',
            'btn_type' => 'secondary',
        ],
        [
            'name' => 'Tromsø',
            'type' => 'aurora mountain',
            'tagline' => 'Aurora Violet',
            'desc' => 'Aurora hunts, fjords, cozy cabins, polar nights.',
            'price' => 1520,
            'img' => 'https://images.unsplash.com/photo-1482192505345-5655af888cc4?auto=format&fit=crop&q=80&w=1200',
            'btn_text' => 'View trip',
            'btn_type' => 'primary',
        ],
        [
            'name' => 'Bali',
            'type' => 'beach',
            'tagline' => 'Lagoon Cyan',
            'desc' => 'Surf breaks, temples, rice terraces, sunsets.',
            'price' => 1240,
            'img' => 'https://images.unsplash.com/photo-1500375592092-40eb2168fd21?auto=format&fit=crop&q=80&w=1200',
            'btn_text' => 'Save spot',
            'btn_type' => 'secondary',
        ],
    ];

    public function setFilter($filter)
    {
        $this->activeFilter = $filter;
    }

    public function render()
    {
        $filtered = $this->activeFilter === 'all'
            ? $this->destinations
            : array_filter($this->destinations, fn($d) => in_array($this->activeFilter, explode(' ', $d['type'])));

        return view('livewire.section.destination-section', [
            'filteredDestinations' => $filtered
        ]);
    }
}
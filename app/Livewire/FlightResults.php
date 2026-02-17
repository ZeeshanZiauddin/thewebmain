<?php

namespace App\Livewire;

use Livewire\Component;
use App\Services\FakeFlightService;

class FlightResults extends Component
{
    public string $departure;
    public string $destination;
    public string $date;
    public float $price;
    public int $limit = 15;

    public array $allFlights = [];
    public array $flights = [];
    public array $allAirlines = [];

    public ?string $selectedAirline = null;
    public ?string $selectedStop = null;
    public string $sortBy = 'price';

    public array $cheapestAirlinePrices = [];
    public array $cheapestStopPrices = [];
    // 🔹 New property to control filters
    public bool $showFilters = true;

    public function mount(
        string $departure,
        string $destination,
        string $date,
        float $price,
        int $limit = 15,
        bool $showFilters = true // Passable parameter
    ) {
        $this->departure = $departure;
        $this->destination = $destination;
        $this->date = $date;
        $this->price = $price;
        $this->limit = $limit;
        $this->showFilters = $showFilters;

        $this->loadFlights();
    }

    protected function loadFlights(): void
    {
        $service = new FakeFlightService();

        $this->allFlights = $service->search(
            departure: $this->departure,
            destination: $this->destination,
            date: $this->date,
            basePrice: $this->price,
            limit: $this->limit
        );

        $this->allAirlines = collect($this->allFlights)->pluck('airline_name')->unique()->toArray();

        $this->computeCheapestPrices();

        $this->applyFilters();
    }

    protected function computeCheapestPrices(): void
    {
        $flights = collect($this->allFlights);

        // Cheapest per airline
        $this->cheapestAirlinePrices = $flights
            ->groupBy('airline_name')
            ->map(fn($group) => $group->min('price'))
            ->toArray();

        // Cheapest per stop
        $this->cheapestStopPrices = $flights
            ->groupBy(fn($flight) => $flight['stopover_line']) // use exact stopover_line: 'Direct', '1 stop', '2 stops'
            ->map(fn($group) => $group->min('price'))
            ->toArray();
    }

    protected function applyFilters(): void
    {
        $filtered = collect($this->allFlights);

        // Filter by airline
        if ($this->selectedAirline) {
            $filtered = $filtered->where('airline_name', $this->selectedAirline);
        }

        // Filter by stops
        if ($this->selectedStop) {
            $filtered = $filtered->filter(function ($flight) {
                if ($this->selectedStop === 'Direct') {
                    return $flight['stopover_line'] === 'Direct';
                }
                // Match if the flight stopover_line starts with the selected stop string
                return str_starts_with($flight['stopover_line'], $this->selectedStop);
            });
        }


        // Sort
        if ($this->sortBy === 'price') {
            $filtered = $filtered->sortBy('price');
        } elseif ($this->sortBy === 'duration') {
            $filtered = $filtered->sortBy('duration_min');
        }

        $this->flights = $filtered->values()->all();

        // Recompute cheapest prices after filtering (optional)
        $this->computeCheapestPrices();
    }

    public function updatedSelectedAirline()
    {
        $this->applyFilters();
    }

    public function updatedSelectedStop()
    {
        $this->applyFilters();
    }

    public function updatedSortBy()
    {
        $this->applyFilters();
    }

    public function render()
    {
        return view('livewire.flight-results');
    }
}
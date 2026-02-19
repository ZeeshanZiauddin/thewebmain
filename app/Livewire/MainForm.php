<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use App\Models\City;
use App\Models\Airport;

class MainForm extends Component
{
    // ------------------------------
    // Form State
    // ------------------------------

    public $journeyType = 'return';
    public $dateType = 'single';
    public $date = '';
    public $from = '';
    public $to = '';
    public $name = '';
    public $email = '';
    public $phone = '';
    public $direct = false;
    public $flightClass = 'economy';

    public $adults = 1;
    public $children = 0;
    public $infants = 0;
    public $dates = '';

    // ------------------------------
    // Mount
    // ------------------------------

    public function mount()
    {
        if ($this->journeyType === 'return') {
            $this->dates = now()->format('d M, Y') . ' ⟶ ' . now()->addDays(10)->format('d M, Y');
        } else {
            $this->dates = now()->format('d M, Y');
        }
    }

    // ------------------------------
    // Reactive Update
    // ------------------------------

    public function updatedJourneyType($value)
    {
        $this->dateType = $value === 'return' ? 'range' : 'single';
    }

    // ------------------------------
    // Validation Rules
    // ------------------------------

    protected function rules()
    {
        return [
            'journeyType' => 'required|in:oneway,return',
            'from' => 'required|string',
            'to' => 'required|string|different:from',
            'name' => 'required|string|min:3',
            'email' => 'required|email',
            'phone' => 'required|digits_between:10,15',
            'flightClass' => 'required|in:economy,business,first',
            'direct' => 'boolean',
            'adults' => 'required|integer|min:1',
            'children' => 'nullable|integer|min:0',
            'infants' => 'nullable|integer|min:0',
            'dates' => 'required|string',
        ];
    }

    protected $messages = [
        'from.required' => 'Please select departure location.',
        'to.required' => 'Please select destination.',
        'to.different' => 'Destination must be different from departure.',
        'name.required' => 'Name is required.',
        'email.required' => 'Email address is required.',
        'email.email' => 'Enter a valid Email Address.',
        'phone.required' => 'Phone number is required.',
        'phone.digits_between' => 'Phone number must be between 10 and 15 digits.',
    ];

    // ------------------------------
    // Resolve Location (City/Airport)
    // ------------------------------

    private function resolveLocation($value)
    {
        if (!str_contains($value, '-')) {
            return null;
        }

        [$type, $id] = explode('-', $value);

        if ($type === 'city') {
            $city = City::with('country')->find($id);

            return $city ? [
                'name' => $city->name,
                'code' => $city->code ?? null, // if city has code
            ] : null;
        }

        if ($type === 'airport') {
            $airport = Airport::find($id);

            return $airport ? [
                'name' => $airport->name,
                'code' => $airport->code,
            ] : null;
        }

        return null;
    }


    // ------------------------------
    // Search Flights
    // ------------------------------

    public function searchFlights()
    {
        // $this->validate();

        // Resolve locations
        $from = $this->resolveLocation($this->from);
        $to = $this->resolveLocation($this->to);

        if (!$from || !$to) {
            $this->addError('from', 'Invalid departure or destination selected.');
            return;
        }

        // ------------------------------
        // Parse Dates
        // ------------------------------

        try {

            if ($this->journeyType === 'oneway') {

                $departureDate = Carbon::createFromFormat('d M, Y', trim($this->dates))
                    ->format('Y-m-d');

                $returnDate = null;

            } else {

                $parts = explode('⟶', $this->dates);

                $departureDate = Carbon::createFromFormat('d M, Y', trim($parts[0]))
                    ->format('Y-m-d');

                $returnDate = Carbon::createFromFormat('d M, Y', trim($parts[1]))
                    ->format('Y-m-d');

                if ($returnDate < $departureDate) {
                    $this->addError('dates', 'Return date must be after departure date.');
                    return;
                }
            }

        } catch (\Exception $e) {
            $this->addError('dates', 'Invalid date format.');
            return;
        }

        // ------------------------------
        // Final API Payload
        // ------------------------------

        $data = [
            'journey_type' => $this->journeyType,

            'from_name' => $from['name'],
            'from_code' => $from['code'],

            'to_name' => $to['name'],
            'to_code' => $to['code'],

            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,

            'flight_class' => $this->flightClass,
            'direct' => $this->direct,

            'adults' => $this->adults,
            'children' => $this->children,
            'infants' => $this->infants,

            'departure_date' => $departureDate,
            'return_date' => $returnDate,
        ];

        // dd($data);
        // dd($data);

        // ------------------------------
        // API Call
        // ------------------------------

        try {

            $response = Http::timeout(15)
                ->acceptJson()
                ->post(env('LEAD_API_ROUTE'), $data);
            // dd($response->body());

            if ($response->successful()) {

                session()->flash('customer_name', $this->name);

                return redirect()->route('thankyou');

                $this->reset(['name', 'email', 'phone']);
            } else {

                session()->flash('error', 'Something went wrong. Please try again.');

            }

        } catch (\Exception $e) {

            session()->flash('error', 'API request failed. Please try again later.');

        }
    }

    // ------------------------------
    // Render
    // ------------------------------

    public function render()
    {
        return view('livewire.main-form2');
    }
}
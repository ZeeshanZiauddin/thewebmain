<?php

use Livewire\Component;
use Livewire\Attributes\Validate;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;
use App\Models\City;
use App\Models\Airport;

new class extends Component {
    // ------------------------------
    // Form State
    // ------------------------------
    #[Validate('required|in:oneway,return', message: 'Please select journey type.')]
    public $journeyType = 'return';

    #[Validate('required|string')]
    public $dateType = 'single';

    #[Validate('required|string')]
    public $dates = '';

    #[Validate('required', message: 'Departure is required')]
    #[Validate('string')]
    public $from = '';

    #[Validate('required', message: 'Destination is required')]
    #[Validate('string')]
    #[Validate('different:from', message: 'Departure and destination cannot be the same.')]
    public $to = '';

    #[Validate('required', message: 'Enter your full name.')]
    #[Validate('string')]
    #[Validate('min:3', message: 'Name must be at least 3 characters.')]
    public $name = '';

    #[Validate('required', message: 'Enter a valid email address.')]
    #[Validate('email', message: 'The email format is invalid.')]
    public $email = '';

    #[Validate('required', message: 'Phone number is required.')]
    #[Validate('regex:/^\+?[0-9]{10,15}$/', message: 'Phone number must be 10-15 digits.')]
    public $phone = '';

    #[Validate('required')]
    #[Validate('in:economy,business,first')]
    public $flightClass = 'economy';

    #[Validate('boolean')]
    public $direct = false;

    #[Validate('required')]
    #[Validate('integer')]
    #[Validate('min:1', message: 'At least 1 adult is required.')]
    public $adults = 1;

    #[Validate('nullable|integer|min:0')]
    public $children = 0;

    #[Validate('nullable|integer|min:0')]
    public $infants = 0;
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
    // Resolve Location (City/Airport)
    // ------------------------------
    private function resolveLocation($value)
    {
        if (!str_contains($value, '-'))
            return null;

        [$type, $id] = explode('-', $value);

        if ($type === 'city') {
            $city = City::with('country')->find($id);

            return $city ? [
                'name' => $city->name,
                'code' => $city->code ?? null,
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
        $this->validate();

        $from = $this->resolveLocation($this->from);
        $to = $this->resolveLocation($this->to);

        if (!$from || !$to) {
            $this->addError('from', 'Invalid departure or destination selected.');
            return;
        }

        try {
            if ($this->journeyType === 'oneway') {
                $departureDate = Carbon::createFromFormat('d M, Y', trim($this->dates))->format('Y-m-d');
                $returnDate = null;
            } else {
                [$depart, $return] = explode('⟶', $this->dates);

                $departureDate = Carbon::createFromFormat('d M, Y', trim($depart))->format('Y-m-d');
                $returnDate = Carbon::createFromFormat('d M, Y', trim($return))->format('Y-m-d');

                if ($returnDate < $departureDate) {
                    $this->addError('dates', 'Return date must be after departure date.');
                    return;
                }
            }
        } catch (\Exception $e) {
            $this->addError('dates', 'Invalid date format.');
            return;
        }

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

        try {
            $response = Http::timeout(15)
                ->acceptJson()
                ->post(env('LEAD_API_ROUTE'), $data);

            if ($response->successful()) {
                session()->flash('customer_name', $this->name);
                $this->reset(['name', 'email', 'phone']);
                return redirect()->route('thankyou');
            } else {
                session()->flash('error', 'Something went wrong. Please try again.');
            }
        } catch (\Exception $e) {
            session()->flash('error', 'API request failed. Please try again later.');
        }
    }

};
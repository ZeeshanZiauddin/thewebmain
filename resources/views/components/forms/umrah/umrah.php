<?php

use Livewire\Component;
use Livewire\Attributes\Validate;
use Livewire\Attributes\Computed;

new class extends Component {

    #[Validate('required', message: 'Departure is required')]
    #[Validate('string')]
    public $departure_from;

    #[Validate('required|string')]
    public $date;

    #[Validate('nullable')]
    #[Validate('integer')]
    #[Validate('min:1', message: 'Minimum 1 night required.')]
    public $nights = 1;

    #[Validate('nullable')]
    #[Validate('string')]
    public $hotel_class = '3_star';

    #[Validate('nullable')]
    #[Validate('in:shifting,non-shifting')]
    public $package_type = 'non-shifting';


    #[Validate('required')]
    #[Validate('integer')]
    #[Validate('min:1', message: 'At least 1 adult is required.')]
    public $adults = 1;

    #[Validate('nullable|integer|min:0')]
    public $children = 0;

    #[Validate('nullable|integer|min:0')]
    public $infants = 0;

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

    public function submit()
    {
        $validated = $this->validate();

        // Logic (e.g., Mail, Database)

        session()->flash('success', 'Your booking request has been submitted!');
        $this->reset(['name', 'email', 'phone', 'departure_from', 'date']);
    }

    #[Computed]
    public function passengersSummary()
    {
        $total = (int) $this->adults + (int) $this->children + (int) $this->infants;
        $class = str_replace('_', ' ', $this->hotel_class);

        return "{$total} Passenger" . ($total > 1 ? 's' : '') . " - " . ucfirst($class);
    }
};
<?php

namespace App\Livewire\Partials;

use Livewire\Component;

class CallBackWidget extends Component
{
    public bool $open = false; // controls visibility of the form
    public string $phone = '';
    public string $message = '';

    protected $rules = [
        'phone' => 'required|min:6|max:15',
    ];

    public function toggleForm()
    {
        $this->open = !$this->open;
        $this->message = '';
    }

    public function submit()
    {
        $this->validate();

        // Save the phone number or send notification
        // Example: dispatch event, save to database, send email, etc.
        // For demonstration, we just show a success message
        $this->message = $this->phone . " Thank you! We'll call you soon.";

        // Clear phone input after submit
        $this->phone = '';

        // Optionally, auto-close after 5 seconds
        $this->dispatchBrowserEvent('callback-submitted');
    }
    public function render()
    {
        return view('livewire.partials.call-back-widget');
    }
}
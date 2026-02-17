<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Newsletter;

class NewsletterForm extends Component
{
    public $from = '';
    public $to = '';
    public $departure_date = '';
    public $return_date = '';
    public $email = '';
    public $phone = '';

    protected $rules = [
        'from' => 'required|string|max:255',
        'to' => 'required|string|max:255',
        'departure_date' => 'required|date',
        'return_date' => 'required|date|after_or_equal:departure_date',
        'email' => 'required|email|unique:newsletters,email',
        'phone' => 'required|string|max:20',
    ];

    public function submit()
    {
        $this->validate();

        Newsletter::create([
            'email' => $this->email,
            'fields' => [
                'from' => $this->from,
                'to' => $this->to,
                'departure_date' => $this->departure_date,
                'return_date' => $this->return_date,
                'phone' => $this->phone,
            ],
        ]);

        session()->flash('message', 'Thank you! Your trip request has been submitted.');

        $this->reset(['from', 'to', 'departure_date', 'return_date', 'email', 'phone']);
    }

    public function render()
    {
        return view('livewire.newsletter-form');
    }
}
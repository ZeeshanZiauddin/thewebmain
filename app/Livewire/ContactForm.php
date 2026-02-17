<?php

namespace App\Livewire;

use Livewire\Component;

class ContactForm extends Component
{
    public $name = '';
    public $phone = '';
    public $whatsapp = '';
    public $email = '';
    public $from = '';
    public $to = '';
    public $message = '';

    protected $rules = [
        'name' => 'required|string|min:3',
        'phone' => 'required|string|min:6|regex:/^\+?\d{6,15}$/',
        'whatsapp' => 'nullable|string|min:6|regex:/^\+?\d{6,15}$/',
        'email' => 'required|email',
        'from' => 'string',
        'to' => 'string',
        'message' => 'nullable|string|max:500',
    ];

    // Custom messages
    protected $messages = [
        'name.required' => 'Please enter your full name.',
        'name.min' => 'Your name must be at least 3 characters.',
        'phone.required' => 'Please enter your phone number.',
        'phone.min' => 'Phone number must be at least 6 digits.',
        'phone.regex' => 'Enter a valid Phone number.',
        'whatsapp.min' => 'WhatsApp number must be at least 6 digits.',
        'whatsapp.regex' => 'Enter a valid Whatsapp Number',
        'email.required' => 'We need your email to contact you.',
        'email.email' => 'Please enter a valid email address.',
        'message.max' => 'Message should not exceed 500 characters.',
    ];
    public function submit()
    {
        $validated = $this->validate();
        dd($validated);
    }

    public function render()
    {
        return view('livewire.contact-form');
    }
}
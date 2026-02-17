<?php

namespace App\Livewire\Forms;

use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class ContactForm extends Component
{
    public $name;
    public $email;
    public $phone;
    public $message;

    public function submit()
    {
        $this->validate([
            'name' => 'required|string|min:2',
            'email' => 'required|email',
            'phone' => 'required|string|min:6',
            'message' => 'required|string|min:10',
        ]);
        sleep(3);

        dd($this->name, $this->email, $this->phone, $this->message);

        // Example: Send email (replace with your email logic)
        // Mail::raw("Name: {$this->name}\nEmail: {$this->email}\nPhone: {$this->phone}\nMessage: {$this->message}", function ($mail) {
        //     $mail->to('support@tripsandholiday.co.uk')
        //         ->subject('New Contact Us Message');
        // });

        // Reset form
        $this->reset(['name', 'email', 'phone', 'message']);

        // Show success notification
        $this->dispatchBrowserEvent('notify', ['type' => 'success', 'message' => 'Message sent successfully!']);
    }
    public function render()
    {
        return view('livewire.forms.contact-form');
    }
}
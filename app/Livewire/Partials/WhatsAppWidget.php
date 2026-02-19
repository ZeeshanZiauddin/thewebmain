<?php

namespace App\Livewire\Partials;

use Livewire\Component;

class WhatsAppWidget extends Component
{
    public string $number = '';
    public string $message = 'Hello! I need assistance.';

    public function mount(string $message = null)
    {
        // Fetch WhatsApp number from db_config
        $site = db_config('website.site', []);
        $this->number = $site['whatsapp'] ?? '';

        if ($message) {
            $this->message = urlencode($message);
        } else {
            $this->message = urlencode($this->message);
        }
    }
    public function render()
    {
        return view('livewire.partials.whats-app-widget');
    }
}
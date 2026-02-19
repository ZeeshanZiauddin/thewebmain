<?php

namespace App\Livewire\Partials;

use Illuminate\Support\Carbon;
use Livewire\Component;

class PwaInstallPopup extends Component
{

    public bool $shouldShow = false;

    public function mount()
    {
        $dismissedUntil = session('pwa_dismissed_until');

        if (!$dismissedUntil || Carbon::now()->greaterThan($dismissedUntil)) {
            $this->shouldShow = true;
        }
    }

    public function dismiss()
    {
        session([
            'pwa_dismissed_until' => Carbon::tomorrow()
        ]);

        $this->shouldShow = false;
    }

    public function render()
    {
        return view('livewire.partials.pwa-install-popup');
    }
}
<?php

namespace App\Livewire\Section;

use Livewire\Component;

class Review extends Component
{
    public function render()
    {
        return view('livewire.section.review', [
            'reviews' => \App\Models\Review::active()
                ->latest()
                ->get(),
        ]);
    }
}
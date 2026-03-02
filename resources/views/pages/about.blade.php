<?php

use Livewire\Component;
use App\Models\Policy;

new class extends Component {
    public $policy;

    public function mount()
    {
        // Fetch the policy record directly within the component
        $this->policy = Policy::where('slug', 'about-us')->firstOrFail();
    }
};
?>

<main id="main" class="pt-28">
    @section('title', 'About Us - Trips And Holiday | UK')

    <livewire:sections.page-hero title="About Us" badge="Learn About Trips & Holiday | UK"
        description="Trips And Holiday is a travel metasearch site that finds and compares the best offers on flights, hotels, car rentals and package holidays. We're free, which means that we never add any booking fees, and we never use cookies to inflate price" />

    <section class="py-24 border-t grid gap-4 rounded-2xl border-border/70 p-5 sm:p-6 ">
        <div class="max-w-7xl mx-auto px-4 py-8">
            <article class="prose dark:prose-invert sm:w-[80%] ">
                {{-- Add ->render() at the end to convert the object to HTML --}}
                {!! \Filament\Forms\Components\RichEditor\RichContentRenderer::make($policy->content)->toHtml() !!}
            </article>
        </div>
    </section>

    {{-- ... rest of your contact details and sections ... --}}

    <x-sections.trust-strip />
    <livewire:sections.reviews />
</main>
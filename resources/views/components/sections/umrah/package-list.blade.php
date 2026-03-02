<?php

use Livewire\Component;
use App\Models\UmrahPackage;

new class extends Component {
    public $phone_display = '';
    public $phone = '';
    public $packages;

    public function mount()
    {
        $this->phone_display = db_config('website.site.whatsapp');

        // Remove everything that is not a digit
        $this->phone = preg_replace('/\D/', '', $this->phone);
        $this->packages = UmrahPackage::with('airline')
            ->where('is_featured', true)
            ->latest()
            ->limit(6)
            ->get();
    }
};
?>

<section class="py-10">
    {{ $phone }}
    <div class="max-w-7xl mx-auto px-4">

        <div class="text-center max-center max-w-3xl mx-auto">
            <p class="text-sm uppercase text-danger font-semibold tracking-wider">Discover Packages</p>
            <h3 class="mt-4 text-2xl sm:text-3xl lg:text-4xl font-heading font-bold">
                Our Best Selling Umrah Packages
            </h3>
            <p class="text-muted mt-3 text-sm md:text-base">
                Embark on your once-in-a-lifetime sacred journey with comfort and peace of mind.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-10">
            @foreach($packages as $package)
                <div
                    class="group rounded-2xl border border-border/70 bg-surface/70 backdrop-blur-xl shadow-glow overflow-hidden flex flex-col h-full transition-all hover:-translate-y-1">

                    <div class="relative h-56 overflow-hidden">
                        <img src="{{ asset('storage/' . ($package->images[0] ?? 'default.jpg')) }}"
                            class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                            alt="{{ $package->short_title }}">

                        @if($package->discount > 0)
                            <div class="absolute top-4 left-4 bg-danger text-white text-xs font-bold px-3 py-1 rounded-full">
                                SAVE £{{ $package->discount }}
                            </div>
                        @endif
                    </div>

                    <div class="p-5 flex-grow">
                        <div class="flex text-danger text-sm mb-2">
                            ★★★★★
                        </div>

                        <h5 class="font-semibold text-xl font-heading leading-tight">
                            {{ $package->long_title }}
                        </h5>

                        <p class="text-sm text-muted mt-2 line-clamp-2">
                            {{ $package->short_description ?? Str::limit($package->description, 100) }}
                        </p>
                    </div>

                    <div class="border-t border-border/70 bg-white/5 text-sm text-text">
                        {{-- Makkah Hotel --}}
                        <div class="flex items-center gap-3 px-5 py-3 border-b border-border/70">
                            <span>🕋</span>
                            <span class="truncate">
                                {{ $package->makkah['hotel'] ?? 'Makkah Hotel' }}
                                <span class="text-muted text-xs">({{ $package->makkah['days'] ?? 0 }} nights)</span>
                            </span>
                        </div>

                        {{-- Madinah Hotel --}}
                        <div class="flex items-center gap-3 px-5 py-3 border-b border-border/70">
                            <span>🕌</span>
                            <span class="truncate">
                                {{ $package->madinah['hotel'] ?? 'Madinah Hotel' }}
                                <span class="text-muted text-xs">({{ $package->madinah['days'] ?? 0 }} nights)</span>
                            </span>
                        </div>

                        {{-- Airline & Price --}}
                        <div class="grid grid-cols-2">
                            <div class="flex items-center gap-2 px-5 py-3 border-e border-border/70 capitalize">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-5 h-5 text-danger"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M6.428 1.151C6.708.591 7.213 0 8 0s1.292.592 1.572 1.151C9.861 1.73 10 2.431 10 3v3.691l5.17 2.585a1.5 1.5 0 0 1 .83 1.342V12a.5.5 0 0 1-.582.493l-5.507-.918-.375 2.253 1.318 1.318A.5.5 0 0 1 10.5 16h-5a.5.5 0 0 1-.354-.854l1.319-1.318-.376-2.253-5.507.918A.5.5 0 0 1 0 12v-1.382a1.5 1.5 0 0 1 .83-1.342L6 6.691V3c0-.568.14-1.271.428-1.849m.894.448C7.111 2.02 7 2.569 7 3v4a.5.5 0 0 1-.276.447l-5.448 2.724a.5.5 0 0 0-.276.447v.792l5.418-.903a.5.5 0 0 1 .575.41l.5 3a.5.5 0 0 1-.14.437L6.708 15h2.586l-.647-.646a.5.5 0 0 1-.14-.436l.5-3a.5.5 0 0 1 .576-.411L15 11.41v-.792a.5.5 0 0 0-.276-.447L9.276 7.447A.5.5 0 0 1 9 7V3c0-.432-.11-.979-.322-1.401C8.458 1.159 8.213 1 8 1s-.458.158-.678.599" />
                                </svg> {{ $package->airline->name ?? 'TBA' }}
                            </div>
                            <div class="flex items-center gap-2 px-5 py-3 font-bold text-primary">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-5 h-5 text-danger"
                                    viewBox="0 0 16 16">
                                    <path
                                        d="M0 5a5 5 0 0 0 4.027 4.905 6.5 6.5 0 0 1 .544-2.073C3.695 7.536 3.132 6.864 3 5.91h-.5v-.426h.466V5.05q-.001-.07.004-.135H2.5v-.427h.511C3.236 3.24 4.213 2.5 5.681 2.5c.316 0 .59.031.819.085v.733a3.5 3.5 0 0 0-.815-.082c-.919 0-1.538.466-1.734 1.252h1.917v.427h-1.98q-.004.07-.003.147v.422h1.983v.427H3.93c.118.602.468 1.03 1.005 1.229a6.5 6.5 0 0 1 4.97-3.113A5.002 5.002 0 0 0 0 5m16 5.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0m-7.75 1.322c.069.835.746 1.485 1.964 1.562V14h.54v-.62c1.259-.086 1.996-.74 1.996-1.69 0-.865-.563-1.31-1.57-1.54l-.426-.1V8.374c.54.06.884.347.966.745h.948c-.07-.804-.779-1.433-1.914-1.502V7h-.54v.629c-1.076.103-1.808.732-1.808 1.622 0 .787.544 1.288 1.45 1.493l.358.085v1.78c-.554-.08-.92-.376-1.003-.787zm1.96-1.895c-.532-.12-.82-.364-.82-.732 0-.41.311-.719.824-.809v1.54h-.005zm.622 1.044c.645.145.943.38.943.796 0 .474-.37.8-1.02.86v-1.674z" />
                                </svg> £{{ number_format($package->price - $package->discount, 2) }}
                            </div>
                        </div>
                    </div>

                    <div class="p-5 flex gap-3">
                        <a href="https://wa.me/{{ $phone }}?text=Inquiry about {{ $package->short_title }}"
                            class="flex-1 inline-flex items-center gap-2 justify-center rounded-xl px-4 py-2.5 text-sm font-semibold text-text border border-border/70 bg-white/5 hover:bg-white/10 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="w-4 w-4 "
                                viewBox="0 0 16 16">
                                <path
                                    d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c0 1.399.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c0-3.626 2.957-6.584 6.591-6.584a6.56 6.56 0 0 1 4.66 1.931 6.56 6.56 0 0 1 1.928 4.66c-.004 3.639-2.961 6.592-6.592 6.592m3.615-4.934c-.197-.099-1.17-.578-1.353-.646-.182-.065-.315-.099-.445.099-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232" />
                            </svg>
                            WhatsApp
                        </a>

                        <a href="#"
                            class="flex-1 inline-flex items-center justify-center rounded-xl px-4 py-2.5 text-sm font-semibold text-ink bg-primary hover:bg-primaryHover transition-colors shadow-lg shadow-primary/20">
                            Book Now
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
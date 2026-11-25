<x-layouts.app :title="(\App\Models\Setting::get('institution_name', 'Laznas Yakesma') . ' — Platform Donasi Resmi')">
    
    <!-- FOTO SLIDER (CAROUSEL BANNER YANG DAPAT DI-CUSTOM DI ADMIN PANEL) -->
    @if(isset($sliders) && $sliders->count() > 0)
        <div x-data="{
            active: 0,
            total: {{ $sliders->count() }},
            timer: null,
            startTimer() {
                if (this.total > 1) {
                    this.timer = setInterval(() => { this.next() }, 5000);
                }
            },
            stopTimer() {
                if (this.timer) clearInterval(this.timer);
            },
            next() {
                this.active = (this.active + 1) % this.total;
            },
            prev() {
                this.active = (this.active - 1 + this.total) % this.total;
            }
        }" 
        x-init="startTimer()"
        @mouseenter="stopTimer()"
        @mouseleave="startTimer()"
        class="relative rounded-2xl sm:rounded-3xl overflow-hidden shadow-md mb-6 sm:mb-8 group bg-slate-900 w-full max-w-[650px] aspect-[650/350] mx-auto">
            
            <!-- Slides -->
            <div class="relative w-full h-full">
                @foreach($sliders as $slider)
                    <div x-show="active === {{ $loop->index }}"
                         x-transition:enter="transition ease-out duration-500"
                         x-transition:enter-start="opacity-0 scale-98"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-300"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-98"
                         class="absolute inset-0 w-full h-full">
                        @if($slider->link_url)
                            <a href="{{ $slider->link_url }}" class="block w-full h-full">
                                <img src="{{ asset($slider->image) }}" alt="{{ $slider->title ?? 'Banner' }}" class="w-full h-full object-cover">
                            </a>
                        @else
                            <img src="{{ asset($slider->image) }}" alt="{{ $slider->title ?? 'Banner' }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                @endforeach
            </div>

            @if($sliders->count() > 1)
                <!-- Previous Button -->
                <button type="button" 
                        @click="prev()"
                        class="absolute left-2.5 sm:left-4 top-1/2 -translate-y-1/2 w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-black/40 hover:bg-black/70 text-white flex items-center justify-center backdrop-blur-xs transition opacity-0 group-hover:opacity-100 focus:opacity-100 cursor-pointer shadow-md">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                <!-- Next Button -->
                <button type="button" 
                        @click="next()"
                        class="absolute right-2.5 sm:right-4 top-1/2 -translate-y-1/2 w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-black/40 hover:bg-black/70 text-white flex items-center justify-center backdrop-blur-xs transition opacity-0 group-hover:opacity-100 focus:opacity-100 cursor-pointer shadow-md">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </button>

                <!-- Indicators Dots -->
                <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex items-center space-x-1.5 z-10 px-2.5 py-1 rounded-full bg-black/35 backdrop-blur-xs">
                    @foreach($sliders as $slider)
                        <button type="button" 
                                @click="active = {{ $loop->index }}" 
                                :class="active === {{ $loop->index }} ? 'w-5 bg-white' : 'w-2 bg-white/50 hover:bg-white/80'"
                                class="h-2 rounded-full transition-all duration-200 cursor-pointer"
                                aria-label="Slide {{ $loop->iteration }}"></button>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <!-- LIVEWIRE CATALOG: SEARCH + KATEGORI PROGRAM + PROGRAM DONASI 2 GRID -->
    <div id="program-list">
        <livewire:campaign-list :selected-category="$selectedCategory" />
    </div>
</x-layouts.app>

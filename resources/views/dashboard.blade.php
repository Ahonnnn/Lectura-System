<x-layout>
    <x-slot:title>{{ $title }}</x-slot>
    
    @foreach ($posts as $post)
    <article class="bg-cobalt-blue text-on-primary rounded-lg p-5 flex flex-col justify-between gap-4">
        <header class="flex flex-col gap-2">
            <div class="flex items-center justify-between gap-2">
            <span class="font-label text-label-sm whitespace-nowrap shrink-0">{{ $post ['code'] }}</span>
            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-primary/25 text-on-primary font-label text-label-sm tabular-nums whitespace-nowrap">
                <i data-lucide="clock" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                {{ $post['start_time'] }} - {{ $post['end_time'] }}
            </span>
            </div>
            <h2 class="font-title text-title-md">{{ $post ['title'] }}</h2>
        </header>

        <div class="flex flex-col gap-1.5">
            <div class="flex items-center gap-2">
            <i data-lucide="map-pin" class="w-4 h-4 stroke-[1.5] shrink-0"></i>
            <p class="font-body text-body-sm">{{ $post ['room'] }}</p>
            </div>
            <div class="flex items-center gap-2">
            <i data-lucide="user" class="w-4 h-4 stroke-[1.5] shrink-0"></i>
            <p class="font-body text-body-sm">{{ $post ['lecturer'] }}</p>
            </div>
        </div>

        <footer class="flex items-center justify-between gap-2 pt-3 border-t border-on-primary/20">
            <span class="px-2.5 py-1 rounded-full bg-primary/25 text-on-primary font-label text-label-sm whitespace-nowrap">
            Tatap Muka
            </span>

            <div class="flex items-center gap-2">
                <button type="button" 
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 min-h-[36px] rounded-full font-label text-label-sm whitespace-nowrap bg-primary text-on-primary hover:opacity-90 transition-opacity">
                <i data-lucide="circle" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                <span>Check In</span>
                </button>

                <a href="/schedule/{{ $post['slug'] }}">
                <button type="button" 
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 min-h-[36px] rounded-full font-label text-label-sm whitespace-nowrap bg-primary text-on-primary hover:opacity-90 transition-opacity">
                <span>Detail</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5 stroke-[1.5]"></i>
                </button>
                </a>
            </div>
            

            
        </footer>
    </article>
    @endforeach
    




</x-layout>
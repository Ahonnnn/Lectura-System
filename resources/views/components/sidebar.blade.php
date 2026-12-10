@props(['active' => 'dashboard'])

<div x-data="{ sidebarOpen: false }" @keydown.escape.window="sidebarOpen = false" class="lg:contents">
  
  <!-- Mobile Top Header Bar (Hanya tampil di layar < lg) -->
  <header class="lg:hidden sticky top-0 z-30 flex items-center justify-between bg-surface border-b border-neutral-border px-5 py-3">
    <div class="flex items-center gap-2.5">
      <div class="w-8 h-8 rounded-md bg-primary text-on-primary flex items-center justify-center shrink-0">
        <i data-lucide="book-open" class="w-4 h-4 stroke-[1.5]"></i>
      </div>
      <span class="font-title text-title-md text-on-surface">Lectura</span>
    </div>

    <button type="button"
            @click="sidebarOpen = true"
            aria-label="Buka menu navigasi"
            class="inline-flex items-center justify-center w-11 h-11 rounded-md border border-neutral-border bg-surface text-on-surface hover:bg-neutral-subtle transition-colors duration-state-change">
      <i data-lucide="menu" class="w-5 h-5 stroke-[1.5]"></i>
    </button>
  </header>

  <!-- Backdrop Overlay Mobile -->
  <div x-show="sidebarOpen"
       x-cloak
       x-transition.opacity.duration.200ms
       @click="sidebarOpen = false"
       aria-hidden="true"
       class="fixed inset-0 z-40 bg-on-surface/40 lg:hidden">
  </div>

  <!-- Sidebar Drawer (Mobile Slide-in & Desktop Fixed Column) -->
  <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
         class="fixed inset-y-0 left-0 z-50 w-[240px] flex flex-col justify-between min-h-screen bg-surface border-r border-neutral-border p-5 transition-transform duration-200 ease-out lg:static lg:translate-x-0">
    
    <div class="flex flex-col gap-8">
      <!-- Brand Logo & Tombol Tutup Mobile -->
      <div class="flex items-center justify-between px-2">
        <div class="flex items-center gap-2.5">
          <div class="w-8 h-8 rounded-md bg-primary text-on-primary flex items-center justify-center shrink-0">
            <i data-lucide="book-open" class="w-4 h-4 stroke-[1.5]"></i>
          </div>
          <span class="font-title text-title-md text-on-surface">Lectura</span>
        </div>

        <button type="button"
                @click="sidebarOpen = false"
                aria-label="Tutup menu navigasi"
                class="lg:hidden inline-flex items-center justify-center w-9 h-9 rounded-md text-text-muted hover:bg-neutral-subtle hover:text-on-surface transition-colors duration-state-change">
          <i data-lucide="x" class="w-4 h-4 stroke-[1.5]"></i>
        </button>
      </div>

      <!-- Navigation Links -->
      <nav aria-label="Main navigation" class="flex flex-col gap-1.5">
        <x-nav-link href="/dashboard" icon="layout-grid" :active="request()->is('dashboard*')">Dashboard</x-nav-link>
        <x-nav-link href="/schedule" icon="calendar-days" :active="request()->is('schedule*')">Schedule</x-nav-link>
        <x-nav-link href="/tasks" icon="list-todo" :active="request()->is('tasks*')">Tasks</x-nav-link>
      </nav>
    </div>

    <!-- User Profile Widget -->
    <div class="flex flex-col gap-3 pt-4 border-t border-neutral-border">
      <div class="flex items-center gap-3 px-2 py-1">
        <img src="{{ auth()->user()->avatar ?? 'https://upload.wikimedia.org/wikipedia/commons/a/ac/Default_pfp.jpg?utm_source=commons.wikimedia.org&utm_campaign=index&utm_content=original' }}" 
             alt="{{ auth()->user()->name ?? 'User Avatar' }}" 
             class="w-9 h-9 rounded-full object-cover border border-neutral-border shrink-0">
        <div class="flex flex-col min-w-0">
          <span class="font-label text-label-lg text-on-surface truncate">{{ auth()->user()->name ?? 'Phiong' }}</span>
          {{-- <span class="font-label text-label-sm text-text-muted truncate">Informatics • Sem 5</span> --}}
        </div>
      </div>
    </div>
  </aside>

</div>

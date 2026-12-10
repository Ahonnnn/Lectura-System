<x-layout >
    <x-slot:title>{{ $title }}</x-slot>

    {{-- <x-task-card></x-task-card> --}}

    @foreach ($tasks as $task)
        
    @endforeach

    <article class="bg-surface rounded-lg border border-primary p-4 flex items-start gap-3.5 cursor-pointer transition-colors duration-state-change">
  <button type="button" aria-label="Tandai selesai" class="mt-0.5 w-6 h-6 rounded-sm border border-neutral-border bg-canvas flex items-center justify-center shrink-0 hover:border-primary transition-colors duration-state-change">
    <i data-lucide="check" class="w-3.5 h-3.5 stroke-[1.5] text-on-primary hidden"></i>
  </button>

  <div class="flex-1 min-w-0 flex flex-col gap-2">
    <div class="flex items-start justify-between gap-2">
      <h2 class="font-title text-title-md text-neutral-strong">{{ $task ['title'] }}</h2>
      <span class="shrink-0 px-2.5 py-0.5 rounded-full bg-error/10 text-error border border-error/25 font-label text-label-sm whitespace-nowrap">Mendesak</span>
    </div>

    <div class="flex flex-wrap items-center gap-3">
      <span class="inline-flex items-center gap-1.5 font-label text-label-sm text-text-muted">
        <span class="w-2 h-2 rounded-full bg-emerald-sage shrink-0"></span>
        {{ $task ['course_id'] }}
      </span>
      <span class="font-label text-label-sm text-text-muted tabular-nums">Tenggat: {{ $task ['due_date'] }}, {{ $task ['due_time'] }}</span>
    </div>

    <div class="flex items-center gap-3 text-text-muted">
      <span class="inline-flex items-center gap-1 font-body text-body-sm">
        <i data-lucide="file-text" class="w-3.5 h-3.5 stroke-[1.5]"></i>
        Catatan tersedia
      </span>
    </div>
  </div>
</article>

</x-layout>
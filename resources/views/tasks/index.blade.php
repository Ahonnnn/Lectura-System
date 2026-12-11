<x-layout>
    <x-slot:title>{{ $title }}</x-slot>

    <div x-data="{ openAddModal: false }" class="flex flex-col gap-6">
        
        <!-- Header & Tombol Tambah Tugas -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="font-headline text-headline-lg text-on-surface">Daftar Tugas</h1>
                <p class="font-body text-body-sm text-text-muted mt-0.5">
                    {{ $tasks->where('is_completed', false)->count() }} tugas aktif • {{ $tasks->where('is_completed', true)->count() }} selesai
                </p>
            </div>

            <button type="button"
                    @click="openAddModal = true"
                    class="min-h-[44px] px-4 py-2.5 rounded-md bg-primary text-on-primary font-label text-label-lg inline-flex items-center justify-center gap-2 hover:opacity-90 transition-opacity duration-state-change">
                <i data-lucide="plus" class="w-4 h-4 stroke-[2]"></i>
                <span>Tambah Tugas</span>
            </button>
        </div>

        <!-- Flash Message -->
        @if (session('status'))
            <div class="rounded-md bg-emerald-tint border border-emerald-sage/30 px-4 py-3 font-body text-body-sm text-on-surface">
                {{ session('status') }}
            </div>
        @endif

        <!-- Daftar Kartu Tugas -->
        <div class="flex flex-col gap-3">
            @forelse ($tasks as $task)
                @php
                    $isUrgent = ! $task->is_completed && $task->due_date && $task->due_date->lte(now()->addDay());
                    $isOverdue = ! $task->is_completed && $task->due_date && $task->due_date->isPast() && ! $task->due_date->isToday();
                @endphp

                <article class="bg-surface rounded-lg border p-4 flex items-start gap-3.5 transition-colors duration-state-change {{ $task->is_completed ? 'border-neutral-border opacity-65' : 'border-neutral-border hover:border-primary' }}">
                    
                    <!-- Tombol Toggle Selesai -->
                    <form action="{{ route('tasks.toggle', $task) }}" method="POST" class="shrink-0">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                aria-label="{{ $task->is_completed ? 'Tandai belum selesai' : 'Tandai selesai' }}"
                                class="mt-0.5 w-6 h-6 rounded-sm border flex items-center justify-center transition-colors duration-state-change {{ $task->is_completed ? 'bg-primary border-primary text-on-primary' : 'border-neutral-border bg-canvas hover:border-primary text-transparent' }}">
                            <i data-lucide="check" class="w-3.5 h-3.5 stroke-[2]"></i>
                        </button>
                    </form>

                    <!-- Konten Tugas -->
                    <div class="flex-1 min-w-0 flex flex-col gap-2">
                        <div class="flex items-start justify-between gap-2">
                            <h2 class="font-title text-title-md {{ $task->is_completed ? 'line-through text-text-muted' : 'text-neutral-strong' }}">
                                {{ $task->title }}
                            </h2>

                            <div class="flex items-center gap-2 shrink-0">
                                @if ($task->is_completed)
                                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-tint text-emerald-sage font-label text-label-sm whitespace-nowrap">
                                        Selesai
                                    </span>
                                @elseif ($isOverdue)
                                    <span class="px-2.5 py-0.5 rounded-full bg-error/10 text-error border border-error/25 font-label text-label-sm whitespace-nowrap">
                                        Terlewat
                                    </span>
                                @elseif ($isUrgent)
                                    <span class="px-2.5 py-0.5 rounded-full bg-error/10 text-error border border-error/25 font-label text-label-sm whitespace-nowrap">
                                        Mendesak
                                    </span>
                                @endif

                                <!-- Tombol Hapus -->
                                <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            aria-label="Hapus tugas"
                                            class="p-1.5 rounded-md text-text-muted hover:text-error hover:bg-error/10 transition-colors duration-state-change">
                                        <i data-lucide="trash-2" class="w-4 h-4 stroke-[1.5]"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- Meta Mata Kuliah & Tenggat -->
                        <div class="flex flex-wrap items-center gap-3">
                            <span class="inline-flex items-center gap-1.5 font-label text-label-sm text-text-muted">
                                <span class="w-2 h-2 rounded-full bg-emerald-sage shrink-0"></span>
                                {{ $task->course?->title ?? 'Tugas Umum' }}
                            </span>

                            @if ($task->due_date)
                                <span class="font-label text-label-sm text-text-muted tabular-nums">
                                    Tenggat: {{ $task->due_date->translatedFormat('d M Y') }}{{ $task->due_time ? ', ' . \Illuminate\Support\Str::substr($task->due_time, 0, 5) : '' }}
                                </span>
                            @endif
                        </div>

                        <!-- Catatan (Hanya tampil jika diisi) -->
                        @if ($task->notes)
                            <div class="flex items-start gap-1.5 text-text-muted pt-0.5">
                                <i data-lucide="file-text" class="w-3.5 h-3.5 stroke-[1.5] mt-0.5 shrink-0"></i>
                                <p class="font-body text-body-sm">{{ $task->notes }}</p>
                            </div>
                        @endif
                    </div>
                </article>
            @empty
                <div class="bg-surface rounded-lg border border-neutral-border p-8 text-center flex flex-col items-center gap-2">
                    <div class="w-10 h-10 rounded-full bg-neutral-subtle flex items-center justify-center text-text-muted">
                        <i data-lucide="check-circle-2" class="w-5 h-5 stroke-[1.5]"></i>
                    </div>
                    <h2 class="font-title text-title-md text-on-surface">Belum ada tugas</h2>
                    <p class="font-body text-body-sm text-text-muted max-w-xs">
                        Klik tombol "Tambah Tugas" di kanan atas untuk mencatat deadline kuliah pertamamu.
                    </p>
                </div>
            @endforelse
        </div>

        <!-- Modal Tambah Tugas -->
        <div x-show="openAddModal"
             x-cloak
             @keydown.escape.window="openAddModal = false"
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-on-surface/40">
            
            <div @click.outside="openAddModal = false"
                 class="w-full max-w-md rounded-lg bg-surface border border-neutral-border p-6 flex flex-col gap-5">
                
                <div class="flex items-center justify-between">
                    <h2 class="font-headline text-headline-md text-on-surface">Tambah Tugas Baru</h2>
                    <button type="button" @click="openAddModal = false" class="p-1.5 rounded-md text-text-muted hover:text-on-surface">
                        <i data-lucide="x" class="w-5 h-5 stroke-[1.5]"></i>
                    </button>
                </div>

                <form action="{{ route('tasks.store') }}" method="POST" class="flex flex-col gap-4">
                    @csrf

                    <div class="flex flex-col gap-1.5">
                        <label for="task-title" class="font-label text-label-lg text-on-surface">Judul Tugas</label>
                        <input id="task-title" name="title" type="text" required placeholder="Contoh: Laporan Praktikum Jaringan"
                               class="min-h-[44px] w-full rounded-md bg-surface border border-neutral-border px-3.5 py-2 font-body text-body-md text-on-surface focus:border-primary focus:ring-0">
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="task-course" class="font-label text-label-lg text-on-surface">Mata Kuliah (Opsional)</label>
                        <select id="task-course" name="course_id"
                                class="min-h-[44px] w-full rounded-md bg-surface border border-neutral-border px-3.5 py-2 font-body text-body-md text-on-surface focus:border-primary focus:ring-0">
                            <option value="">-- Tugas Umum --</option>
                            @foreach ($courses as $course)
                                <option value="{{ $course->id }}">{{ $course->code }} - {{ $course->title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div class="flex flex-col gap-1.5">
                            <label for="task-date" class="font-label text-label-lg text-on-surface">Tanggal Tenggat</label>
                            <input id="task-date" name="due_date" type="date" required value="{{ now()->toDateString() }}"
                                   class="min-h-[44px] w-full rounded-md bg-surface border border-neutral-border px-3.5 py-2 font-body text-body-md text-on-surface focus:border-primary focus:ring-0">
                        </div>

                        <div class="flex flex-col gap-1.5">
                            <label for="task-time" class="font-label text-label-lg text-on-surface">Jam (Opsional)</label>
                            <input id="task-time" name="due_time" type="time" value="23:59"
                                   class="min-h-[44px] w-full rounded-md bg-surface border border-neutral-border px-3.5 py-2 font-body text-body-md text-on-surface focus:border-primary focus:ring-0">
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="task-notes" class="font-label text-label-lg text-on-surface">Catatan (Opsional)</label>
                        <textarea id="task-notes" name="notes" rows="2" placeholder="Link pengumpulan, format file, dll."
                                  class="w-full rounded-md bg-surface border border-neutral-border px-3.5 py-2 font-body text-body-md text-on-surface focus:border-primary focus:ring-0"></textarea>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button type="button" @click="openAddModal = false"
                                class="min-h-[44px] px-4 rounded-md border border-neutral-border font-label text-label-lg text-text-muted hover:text-on-surface">
                            Batal
                        </button>
                        <button type="submit"
                                class="min-h-[44px] px-5 rounded-md bg-primary text-on-primary font-label text-label-lg hover:opacity-90">
                            Simpan Tugas
                        </button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-layout>

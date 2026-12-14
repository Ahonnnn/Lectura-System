<!DOCTYPE html>
<html lang="id" class="h-full bg-canvas">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $title ?? 'Lectura — Student Schedule & Reminder Dashboard' }}</title>
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  
  <script src="https://unpkg.com/lucide@latest"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

  @vite(['resources/css/app.css', 'resources/js/app.js'])
  
  <style>
    [x-cloak] { display: none !important; }
    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
  </style>
</head>
<body class="min-h-full bg-canvas text-on-surface font-body antialiased overflow-x-hidden">
  <div class="min-h-screen w-full flex flex-col lg:grid lg:grid-cols-[240px_minmax(0,1fr)]">
    <x-sidebar />
    
    <main class="flex-1 w-full min-w-0 p-5 lg:p-8 flex flex-col gap-6">
      {{-- <x-header>{{ $title }}</x-header> --}}
      {{ $slot }}
    </main>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (window.lucide) lucide.createIcons();
    });
  </script>
</body>
</html>

<!DOCTYPE html>
<html lang="en" class="scroll-smooth">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="icon" href="{{ asset('favicon.ico') }}" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css"
    integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
  <script src="//unpkg.com/alpinejs" defer></script>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            jobify: '#7c3aed',
            ink: '#0a0a0a',
            panel: '#151515',
            pill: '#202020',
          },
          fontFamily: {
            sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
          },
        },
      },
    }
  </script>
  <title>Jobify | Find Your Next Great Job</title>
</head>

<body class="bg-ink text-white font-sans min-h-screen flex flex-col antialiased selection:bg-jobify selection:text-white">
  <nav class="border-b border-white/5">
    <div class="relative max-w-6xl mx-auto flex items-center justify-between gap-4 px-4 sm:px-6 py-4">
      <a href="/" class="flex items-center gap-2.5 shrink-0">
        <span class="text-xl font-extrabold tracking-tight text-white">Jobify<span class="text-jobify">.</span></span>
      </a>

      <ul class="flex items-center gap-7 text-sm font-medium text-gray-400">
        <li>
          <a href="/" class="{{ request()->is('/') ? 'text-white' : 'hover:text-white transition' }}">Jobs</a>
        </li>
      </ul>

      <a href="/listings/create" class="inline-flex items-center gap-2 font-semibold text-white hover:text-jobify transition whitespace-nowrap">
        <span class="w-2.5 h-2.5 rounded-[2px] bg-jobify"></span> Post a Job
      </a>
    </div>
  </nav>

  <main class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 pb-20">
    {{ $slot }}
  </main>

  <footer class="border-t border-white/5">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 py-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-gray-500">
      <p>Copyright &copy; {{ date('Y') }} Jobify. All rights reserved.</p>
      <div class="flex items-center gap-5">
        <a href="/" class="hover:text-jobify transition">Jobs</a>
        <a href="/listings/create" class="text-gray-300 hover:text-jobify transition">Post a Job</a>
      </div>
    </div>
  </footer>

  <x-flash-message />
</body>

</html>

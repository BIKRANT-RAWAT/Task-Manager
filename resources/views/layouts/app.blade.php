
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Task Manager</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <script src="//unpkg.com/alpinejs" defer></script>

  {{-- blade-formatter-disable --}}
  <style type="text/tailwindcss">
    body {
      @apply bg-slate-50 text-slate-800 antialiased;
      
    }

    .btn {
      @apply inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-semibold text-slate-700 bg-white shadow-sm ring-1 ring-slate-200 transition-all duration-200 hover:bg-slate-100 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-500;
    }

    .link {
      @apply font-medium text-indigo-600 underline decoration-indigo-300 underline-offset-4 hover:text-indigo-800 transition-colors;
    }

    label {
      @apply block text-sm font-semibold text-slate-700 mb-2;
    }

    input,
    textarea {
      @apply appearance-none w-full rounded-lg border border-slate-200 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-100 transition-all;
    }

    .error {
      @apply mt-1 text-sm font-medium text-red-500;
    }
  </style>
  {{-- blade-formatter-enable --}}

  @yield('styles')
</head>

<body class="min-h-screen bg-[#F1F5F9] px-4 py-10 sm:px-6">

  <main class="mx-auto max-w-2xl">

    <header class="mb-8">
      <div class="mb-2 flex items-center gap-3">
        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-md">
          <svg xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
            class="h-6 w-6">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
          </svg>
        </div>

        <div>
          <p class="text-xs font-semibold uppercase tracking-widest text-indigo-600">
            Task Manager
          </p>
          <h1 class="text-2xl font-bold tracking-tight text-slate-900">
            @yield('title')
          </h1>
        </div>
      </div>

      <div class="mt-5 h-px bg-slate-200"></div>
    </header>

    <div x-data="{ flash: true }">

      @if (session()->has('success'))
        <div x-show="flash"
          class="relative mb-6 flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-4 text-sm text-green-800 shadow-sm"
          role="alert">

          <svg xmlns="http://www.w3.org/2000/svg" fill="none"
            viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
            class="mt-0.5 h-5 w-5 shrink-0 text-green-600">
            <path stroke-linecap="round" stroke-linejoin="round"
              d="m4.5 12.75 6 6 9-13.5" />
          </svg>

          <div class="flex-1">
            <strong class="font-semibold">Success!</strong>
            <div class="mt-1">{{ session('success') }}</div>
          </div>

          <button type="button" @click="flash = false"
            class="rounded-md p-1 text-green-700 transition hover:bg-green-100"
            aria-label="Dismiss notification">

            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
              viewBox="0 0 24 24" stroke-width="1.5"
              stroke="currentColor" class="h-5 w-5">
              <path stroke-linecap="round" stroke-linejoin="round"
                d="M6 18 18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
      @endif

      @yield('content')

    </div>

    <footer class="mt-10 border-t border-slate-200 pt-5 text-center">
      <p class="text-xs text-slate-400">
        Stay organized. Get things done.
      </p>
    </footer>

  </main>

</body>
</html>

<x-layout>
  <section class="pt-12 pb-6 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
    <div>
      <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">My Applications</h1>
      <p class="text-sm text-gray-500 mt-2">Track every role you've applied to and follow your progress.</p>
    </div>
    <a href="/"
      class="inline-flex items-center justify-center gap-2 bg-pill text-gray-200 text-sm font-semibold px-4 py-2.5 rounded-xl hover:bg-jobify hover:text-white transition">
      <i class="fa-solid fa-magnifying-glass text-xs"></i> Browse jobs
    </a>
  </section>

  @if($applications->isNotEmpty())
  @php
    $inProgress = $applications->whereIn('status', ['pending', 'reviewed', 'interview'])->count();
    $offers = $applications->where('status', 'offered')->count();
  @endphp
  <div class="grid gap-4 sm:grid-cols-3 mb-8">
    <x-card class="p-5">
      <p class="text-xs text-gray-500">Total applications</p>
      <p class="text-2xl font-bold text-white mt-1">{{ $applications->count() }}</p>
    </x-card>
    <x-card class="p-5">
      <p class="text-xs text-gray-500">In progress</p>
      <p class="text-2xl font-bold text-jobify mt-1">{{ $inProgress }}</p>
    </x-card>
    <x-card class="p-5">
      <p class="text-xs text-gray-500">Offers</p>
      <p class="text-2xl font-bold text-emerald-400 mt-1">{{ $offers }}</p>
    </x-card>
  </div>
  @endif

  <div class="space-y-4">
    @forelse($applications as $application)
    @php
      $listing = $application->listing;
      $company = $listing?->companyProfile;
      $logoUrl = $listing?->display_logo_url;
    @endphp

    <div class="bg-panel border border-white/5 rounded-2xl p-5 sm:p-6 hover:border-white/10 transition">
      <div class="flex flex-col sm:flex-row sm:items-start gap-4">
        <div class="w-14 h-14 shrink-0 rounded-xl bg-white grid place-items-center overflow-hidden">
          @if($logoUrl)
          <img src="{{ $logoUrl }}" alt="{{ $listing->company }}" class="w-full h-full object-contain p-2" />
          @else
          <span class="text-jobify text-xl font-black">{{ strtoupper(substr($listing?->company ?? 'J', 0, 1)) }}</span>
          @endif
        </div>

        <div class="flex-1 min-w-0">
          <div class="flex flex-wrap items-center gap-2">
            <a href="/listings/{{ $listing->id }}" class="text-lg font-bold text-white hover:text-jobify transition">
              {{ $listing->title }}
            </a>
            <x-status-badge :status="$application->status" />
          </div>

          <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-gray-500 mt-1.5">
            <span class="text-gray-400 font-medium">
              @if($company)
              <a href="/companies/{{ $company->slug }}" class="hover:text-jobify transition">
                <i class="fa-solid fa-building mr-1"></i>{{ $listing->company }}
              </a>
              @else
              <i class="fa-solid fa-building mr-1"></i>{{ $listing->company }}
              @endif
            </span>
            <span><i class="fa-solid fa-location-dot mr-1"></i>{{ $listing->location }}</span>
            <span><i class="fa-regular fa-calendar mr-1"></i>Applied {{ $application->created_at->format('M j, Y') }}</span>
          </div>

          @if($application->cover_letter)
          <p class="mt-3 text-sm text-gray-400 leading-relaxed whitespace-pre-line line-clamp-3">{{ $application->cover_letter }}</p>
          @endif

          <div class="mt-4 flex flex-wrap items-center gap-2">
            <a href="/applications/{{ $application->id }}/cv"
              class="inline-flex items-center gap-2 bg-pill text-gray-200 text-xs font-semibold px-3 py-2 rounded-lg hover:bg-jobify hover:text-white transition">
              <i class="fa-solid fa-file-arrow-down"></i> Download CV
            </a>
            <form method="POST" action="/applications/{{ $application->id }}"
              onsubmit="return confirm('Withdraw this application?');">
              @csrf
              @method('DELETE')
              <button type="submit"
                class="inline-flex items-center gap-2 text-xs font-semibold text-rose-400 hover:text-rose-300 px-3 py-2 rounded-lg hover:bg-rose-400/10 transition">
                <i class="fa-solid fa-xmark"></i> Withdraw
              </button>
            </form>
          </div>
        </div>
      </div>
    </div>
    @empty
    <x-card class="p-12 text-center">
      <div class="w-14 h-14 mx-auto rounded-2xl bg-pill grid place-items-center text-jobify text-xl">
        <i class="fa-solid fa-file-lines"></i>
      </div>
      <h2 class="text-lg font-bold text-white mt-4">No applications yet</h2>
      <p class="text-sm text-gray-500 mt-1 max-w-md mx-auto">
        Find a role that fits your skills, upload your CV, and track its status right here.
      </p>
      <a href="/"
        class="inline-flex items-center gap-2 mt-5 bg-jobify text-white text-sm font-semibold px-5 py-2.5 rounded-xl hover:bg-jobify/80 transition">
        <i class="fa-solid fa-briefcase text-xs"></i> Find your next job
      </a>
    </x-card>
    @endforelse
  </div>
</x-layout>

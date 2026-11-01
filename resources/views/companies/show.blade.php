<x-layout>
  <a href="/companies" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-white mt-8 mb-4 transition">
    <i class="fa-solid fa-arrow-left"></i> All companies
  </a>

  <x-card class="p-8 sm:p-10 relative overflow-hidden">
    <div class="absolute inset-x-0 top-0 h-28 bg-gradient-to-r from-jobify/25 via-jobify/5 to-transparent"></div>

    <div class="relative flex flex-col sm:flex-row sm:items-center gap-6">
      <div class="w-20 h-20 rounded-2xl bg-white grid place-items-center overflow-hidden shrink-0">
        @if($company->logo_url)
        <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" class="w-full h-full object-contain p-2" />
        @else
        <span class="text-jobify text-3xl font-black">{{ strtoupper(substr($company->name, 0, 1)) }}</span>
        @endif
      </div>

      <div class="flex-1">
        <h1 class="text-2xl sm:text-3xl font-bold text-white">{{ $company->name }}</h1>
        <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-gray-400 mt-2">
          @if($company->industry)
          <span><i class="fa-solid fa-briefcase text-jobify mr-1.5"></i>{{ $company->industry }}</span>
          @endif
          @if($company->location)
          <span><i class="fa-solid fa-location-dot text-jobify mr-1.5"></i>{{ $company->location }}</span>
          @endif
          @if($company->website)
          <a href="{{ $company->website }}" target="_blank" rel="noopener" class="hover:text-jobify transition">
            <i class="fa-solid fa-globe mr-1.5"></i>Website
          </a>
          @endif
        </div>
      </div>

      <div class="sm:text-right">
        <span class="inline-flex items-center gap-2 bg-pill text-gray-300 text-xs font-medium px-3 py-2 rounded-lg">
          <span class="w-2 h-2 rounded-full bg-jobify"></span>
          {{ $company->listings_count }} open {{ $company->listings_count === 1 ? 'job' : 'jobs' }}
        </span>
      </div>
    </div>

    @if($company->description)
    <p class="relative text-sm text-gray-300 leading-relaxed mt-6 max-w-3xl">{{ $company->description }}</p>
    @endif
  </x-card>

  <section class="mt-10">
    <h2 class="flex items-center gap-2 text-sm font-semibold text-white mb-4">
      <span class="w-2.5 h-2.5 rounded-[2px] bg-white"></span> Open jobs at {{ $company->name }}
    </h2>

    <div class="space-y-3">
      @forelse($listings as $listing)
      <x-listing-card :listing="$listing" />
      @empty
      <p class="text-gray-500">No open jobs right now.</p>
      @endforelse
    </div>
  </section>
</x-layout>

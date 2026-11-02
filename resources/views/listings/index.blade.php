<x-layout>
  @if (!Auth::check())
    @include('partials._hero')
  @endif

  @include('partials._search')

  @php
    $topJobs = $listings->take(3);
    $tags = $listings->flatMap(fn ($listing) => array_map('trim', explode(',', $listing->tags)))
        ->filter()
        ->unique()
        ->take(24);
  @endphp

  @if($topJobs->count())
  <section class="mb-10">
    <h2 class="flex items-center gap-2 text-sm font-semibold text-white mb-4">
      <span class="w-2.5 h-2.5 rounded-[2px] bg-white"></span> Top jobs
    </h2>
    <div class="grid gap-4 md:grid-cols-3">
      @foreach($topJobs as $listing)
      @php
        $company = $listing->companyProfile;
        $companyUrl = $company ? '/companies/' . $company->slug : null;
        $logoUrl = $listing->display_logo_url;
      @endphp
      <div
        class="group relative flex flex-col bg-panel border border-white/5 rounded-2xl p-5 hover:border-jobify transition">
        <div class="text-[11px] text-gray-500 mb-6">
          @if($companyUrl)
          <a href="{{ $companyUrl }}" class="relative z-10 inline-flex items-center gap-1.5 hover:text-jobify transition">
            {{$listing->company}}
            <i class="fa-solid fa-arrow-up-right-from-square text-[9px]"></i>
          </a>
          @else
          {{$listing->company}}
          @endif
        </div>
        <h3 class="text-center text-lg font-bold leading-snug text-white group-hover:text-jobify transition mb-1">
          <a href="/listings/{{$listing->id}}" class="after:absolute after:inset-0">{{$listing->title}}</a>
        </h3>
        <p class="text-center text-[11px] text-gray-500 mb-6">Full Time - {{$listing->location}}</p>
        <div class="mt-auto flex items-end justify-between gap-3">
          <x-listing-tags :tagsCsv="$listing->tags" />
          @if($companyUrl)
          <a href="{{ $companyUrl }}" class="relative z-10 w-10 h-10 shrink-0 rounded-lg bg-white grid place-items-center overflow-hidden"
            title="{{ $listing->company }}">
            @if($logoUrl)
            <img src="{{ $logoUrl }}" alt="{{ $listing->company }}" class="w-full h-full object-contain p-1" />
            @else
            <span class="text-jobify font-black">{{ strtoupper(substr($listing->company, 0, 1)) }}</span>
            @endif
          </a>
          @else
          <span class="w-10 h-10 shrink-0 rounded-lg bg-white grid place-items-center overflow-hidden">
            @if($logoUrl)
            <img src="{{ $logoUrl }}" alt="{{ $listing->company }}" class="w-full h-full object-contain p-1" />
            @else
            <span class="text-jobify font-black">{{ strtoupper(substr($listing->company, 0, 1)) }}</span>
            @endif
          </span>
          @endif
        </div>
      </div>
      @endforeach
    </div>
  </section>
  @endif

  @if($tags->count())
  <section class="mb-10">
    <h2 class="flex items-center gap-2 text-sm font-semibold text-white mb-4">
      <span class="w-2.5 h-2.5 rounded-[2px] bg-white"></span> Tags
    </h2>
    <div class="flex flex-wrap gap-2">
      @foreach($tags as $tag)
      <a href="/?tag={{ urlencode($tag) }}"
        class="bg-pill text-gray-300 text-xs font-medium px-4 py-2 rounded-lg hover:bg-jobify hover:text-white transition">{{$tag}}</a>
      @endforeach
    </div>
  </section>
  @endif

  <section id="find-jobs">
    <div class="flex items-center justify-between mb-4">
      <h2 class="flex items-center gap-2 text-sm font-semibold text-white">
        <span class="w-2.5 h-2.5 rounded-[2px] bg-white"></span> Find Jobs
      </h2>
      <div class="flex items-center gap-2">
        <button type="button" aria-label="Grid view" class="w-8 h-8 rounded-md bg-pill text-white grid place-items-center">
          <i class="fa-solid fa-table-cells-large text-xs"></i>
        </button>
        <button type="button" aria-label="List view" class="w-8 h-8 rounded-md bg-pill text-gray-500 hover:text-white grid place-items-center transition">
          <i class="fa-solid fa-list text-xs"></i>
        </button>
        <button type="button" class="h-8 px-4 rounded-md bg-pill text-gray-300 hover:text-white text-xs font-medium transition">Filter</button>
      </div>
    </div>

    <div class="space-y-3">
      @forelse($listings as $listing)
      <x-listing-card :listing="$listing" />
      @empty
      <p class="text-gray-500">No listings found</p>
      @endforelse
    </div>

    <div class="mt-6">
      {{ $listings->links() }}
    </div>
  </section>
</x-layout>

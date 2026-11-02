@props(['listing'])

@php
  $company = $listing->companyProfile;
  $companyUrl = $company ? '/companies/' . $company->slug : null;
  $logoUrl = $listing->display_logo_url;
@endphp

<div
  class="group relative flex flex-col sm:flex-row sm:items-center gap-4 bg-panel border border-white/5 rounded-2xl p-5 hover:border-jobify transition">
  @if($companyUrl)
  <a href="{{ $companyUrl }}" class="relative z-10 w-16 h-16 shrink-0 rounded-xl bg-white grid place-items-center overflow-hidden">
    @if($logoUrl)
    <img class="w-full h-full object-contain p-2" src="{{ $logoUrl }}" alt="{{ $listing->company }}" />
    @else
    <span class="text-jobify text-2xl font-black">{{ strtoupper(substr($listing->company, 0, 1)) }}</span>
    @endif
  </a>
  @else
  <div class="w-16 h-16 shrink-0 rounded-xl bg-white grid place-items-center overflow-hidden">
    @if($logoUrl)
    <img class="w-full h-full object-contain p-2" src="{{ $logoUrl }}" alt="{{ $listing->company }}" />
    @else
    <span class="text-jobify text-2xl font-black">{{ strtoupper(substr($listing->company, 0, 1)) }}</span>
    @endif
  </div>
  @endif

  <div class="flex-1 min-w-0">
    <div class="text-xs text-gray-500">
      @if($companyUrl)
      <a href="{{ $companyUrl }}" class="relative z-10 hover:text-jobify transition">{{ $listing->company }}</a>
      @else
      {{ $listing->company }}
      @endif
    </div>
    <h3 class="text-lg font-bold text-white group-hover:text-jobify transition truncate">
      <a href="/listings/{{$listing->id}}" class="after:absolute after:inset-0">{{$listing->title}}</a>
    </h3>
    <p class="text-xs text-gray-500 mt-1">Full Time - {{$listing->location}}</p>
  </div>

  <div class="flex flex-wrap items-center gap-2 sm:gap-3">
    <x-listing-tags :tagsCsv="$listing->tags" />
    <span class="bg-pill text-gray-300 text-[11px] font-medium px-3 py-1.5 rounded-lg">{{$listing->location}}</span>
    <span class="bg-pill text-gray-300 text-[11px] font-medium px-3 py-1.5 rounded-lg">{{ $listing->created_at->diffForHumans(null, true, true) }}</span>
  </div>
</div>

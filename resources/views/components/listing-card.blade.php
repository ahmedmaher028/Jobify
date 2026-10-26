@props(['listing'])

<div
  class="group relative flex flex-col sm:flex-row sm:items-center gap-4 bg-panel border border-white/5 rounded-2xl p-5 hover:border-jobify transition">
  <div class="flex-1 min-w-0">
    <div class="text-xs text-gray-500">
      {{ $listing->company }}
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

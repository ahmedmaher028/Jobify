<x-layout>
  <a href="/" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-white mt-8 mb-4 transition">
    <i class="fa-solid fa-arrow-left"></i> Back to jobs
  </a>

  <x-card class="p-8 sm:p-10 max-w-3xl mx-auto">
    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">
      {{$listing->title}}
    </h1>

    <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-gray-400 mt-2">
      <span class="font-semibold text-gray-200">{{$listing->company}}</span>
      <span class="inline-flex items-center gap-1.5">
        <i class="fa-solid fa-location-dot text-jobify"></i> {{$listing->location}}
      </span>
      <span class="inline-flex items-center gap-1.5">
        <i class="fa-regular fa-clock text-jobify"></i> Posted {{ $listing->created_at->diffForHumans() }}
      </span>
    </div>

    <div class="mt-4">
      <x-listing-tags :tagsCsv="$listing->tags" />
    </div>

    <div class="border-t border-white/10 w-full my-8"></div>

    <div class="w-full">
      <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
        <span class="w-2.5 h-2.5 rounded-[2px] bg-white"></span> Job Description
      </h2>
      <div class="text-base text-gray-300 leading-relaxed space-y-6 whitespace-pre-line">{{$listing->description}}</div>
    </div>
  </x-card>
</x-layout>

<x-layout>
  <a href="/" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-white mt-8 mb-4 transition">
    <i class="fa-solid fa-arrow-left"></i> Back to jobs
  </a>

  @php
    $company = $listing->companyProfile;
    $companyUrl = $company ? '/companies/' . $company->slug : null;
    $logoUrl = $listing->display_logo_url;
  @endphp

  <div class="mx-auto max-w-5xl grid gap-6 lg:grid-cols-[minmax(0,1fr)_320px] items-start">
    <x-card class="p-8 sm:p-10">
      <div class="flex flex-col sm:flex-row sm:items-start gap-5">
        @if($companyUrl)
        <a href="{{ $companyUrl }}" class="w-20 h-20 shrink-0 rounded-2xl bg-white grid place-items-center overflow-hidden">
          @if($logoUrl)
          <img class="w-full h-full object-contain p-2" src="{{ $logoUrl }}" alt="{{ $listing->company }}" />
          @else
          <span class="text-jobify text-4xl font-black">{{ strtoupper(substr($listing->company, 0, 1)) }}</span>
          @endif
        </a>
        @else
        <div class="w-20 h-20 shrink-0 rounded-2xl bg-white grid place-items-center overflow-hidden">
          @if($logoUrl)
          <img class="w-full h-full object-contain p-2" src="{{ $logoUrl }}" alt="{{ $listing->company }}" />
          @else
          <span class="text-jobify text-4xl font-black">{{ strtoupper(substr($listing->company, 0, 1)) }}</span>
          @endif
        </div>
        @endif

        <div class="min-w-0 flex-1">
          <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-white">
            {{$listing->title}}
          </h1>

          <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-sm text-gray-400 mt-2">
            <span class="font-semibold text-gray-200">
              @if($companyUrl)
              <a href="{{ $companyUrl }}" class="inline-flex items-center gap-1.5 hover:text-jobify transition">
                <i class="fa-solid fa-building text-jobify"></i> {{$listing->company}}
              </a>
              @else
              {{$listing->company}}
              @endif
            </span>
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
        </div>
      </div>

      <div class="border-t border-white/10 w-full my-8"></div>

      <div class="w-full">
        <h2 class="text-lg font-bold mb-4 flex items-center gap-2">
          <span class="w-2.5 h-2.5 rounded-[2px] bg-white"></span> Job Description
        </h2>
        <div class="text-base text-gray-300 leading-relaxed space-y-6 whitespace-pre-line">{{$listing->description}}</div>
      </div>
    </x-card>

    <aside class="space-y-4 lg:sticky lg:top-6">
      @if($company)
      <x-card class="p-6">
        <div class="flex items-center gap-4">
          <div class="w-14 h-14 shrink-0 rounded-xl bg-white grid place-items-center overflow-hidden">
            @if($company->logo_url)
            <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" class="w-full h-full object-contain p-2" />
            @else
            <span class="text-jobify text-xl font-black">{{ strtoupper(substr($company->name, 0, 1)) }}</span>
            @endif
          </div>
          <div class="min-w-0">
            <h2 class="font-bold text-white truncate">{{ $company->name }}</h2>
            <p class="text-xs text-gray-500">{{ $company->industry ?? 'Company profile' }}</p>
          </div>
        </div>

        @if($company->description)
        <p class="text-sm text-gray-400 leading-relaxed mt-4">{{ $company->description }}</p>
        @endif

        <div class="mt-4 space-y-1.5 text-xs text-gray-500">
          @if($company->location)
          <p><i class="fa-solid fa-location-dot text-jobify mr-2"></i>{{ $company->location }}</p>
          @endif
          @if($company->website)
          <p class="truncate"><i class="fa-solid fa-globe text-jobify mr-2"></i>{{ $company->website }}</p>
          @endif
        </div>

        <a href="{{ $companyUrl }}"
          class="mt-5 inline-flex w-full items-center justify-center gap-2 bg-pill text-gray-200 text-sm font-semibold py-2.5 rounded-xl hover:bg-jobify hover:text-white transition">
          View company profile <i class="fa-solid fa-arrow-right text-xs"></i>
        </a>
      </x-card>
      @endif

      <x-card class="p-6 space-y-3">
        <h2 class="text-sm font-semibold text-white">Contact employer</h2>
        <a href="mailto:{{$listing->email}}"
          class="block text-center bg-jobify text-white py-3 rounded-xl text-sm font-semibold hover:bg-jobify/80 transition">
          <i class="fa-solid fa-envelope mr-1.5"></i> Email employer
        </a>
        <a href="{{$listing->website}}" target="_blank" rel="noopener"
          class="block text-center bg-pill text-white py-3 rounded-xl text-sm font-semibold hover:bg-white/10 transition">
          <i class="fa-solid fa-globe mr-1.5"></i> Visit website
        </a>
      </x-card>
    </aside>
  </div>
</x-layout>

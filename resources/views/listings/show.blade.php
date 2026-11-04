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

      <x-card class="p-6" id="apply">
        <h2 class="text-sm font-semibold text-white flex items-center gap-2">
          <span class="w-2 h-2 rounded-[2px] bg-jobify"></span> Apply for this role
        </h2>

        @error('cv')
        <p class="mt-3 text-xs text-rose-400 bg-rose-400/10 border border-rose-400/20 rounded-lg px-3 py-2">{{ $message }}</p>
        @enderror

        @auth
          @if($listing->user_id == auth()->id())
          <p class="text-sm text-gray-400 mt-3">You posted this job. Review candidates and update their status from your dashboard.</p>
          <div class="mt-4 flex items-center justify-between bg-ink border border-white/5 rounded-xl px-4 py-3">
            <span class="text-xs text-gray-500">Applications received</span>
            <span class="text-sm font-bold text-white">{{ $applicationsCount }}</span>
          </div>
          <a href="/listings/{{ $listing->id }}/applications"
            class="mt-3 inline-flex w-full items-center justify-center gap-2 bg-jobify text-white text-sm font-semibold py-2.5 rounded-xl hover:bg-jobify/80 transition">
            <i class="fa-solid fa-users text-xs"></i> Manage applications
          </a>
          @elseif($userApplication)
          <p class="text-sm text-gray-400 mt-3">You applied for this role on {{ $userApplication->created_at->format('M j, Y') }}.</p>
          <div class="mt-3 flex items-center justify-between gap-2">
            <span class="text-xs text-gray-500">Current status</span>
            <x-status-badge :status="$userApplication->status" />
          </div>
          <a href="/applications"
            class="mt-4 inline-flex w-full items-center justify-center gap-2 bg-pill text-gray-200 text-sm font-semibold py-2.5 rounded-xl hover:bg-white/10 transition">
            <i class="fa-solid fa-clock-rotate-left text-xs"></i> View application history
          </a>
          @else
          <p class="text-sm text-gray-400 mt-2">Send your CV to apply. You can track the status from your applications page.</p>

          <form method="POST" action="/listings/{{ $listing->id }}/applications" enctype="multipart/form-data" class="mt-4 space-y-4">
            @csrf
            <div>
              <label for="cv" class="block text-xs font-medium text-gray-300 mb-1.5">CV / Resume <span class="text-rose-400">*</span></label>
              <input id="cv" type="file" name="cv" accept=".pdf,.doc,.docx" required
                class="w-full bg-ink border border-white/10 rounded-lg p-2.5 text-xs text-gray-400 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-pill file:text-gray-200 file:text-xs hover:file:bg-jobify/20" />
              <p class="text-[11px] text-gray-500 mt-1.5">PDF, DOC, or DOCX · max 5 MB</p>
            </div>

            <div>
              <label for="cover_letter" class="block text-xs font-medium text-gray-300 mb-1.5">
                Cover letter <span class="text-gray-600">(optional)</span>
              </label>
              <textarea id="cover_letter" name="cover_letter" rows="4" maxlength="2000"
                placeholder="Tell the employer why you're a great fit..."
                class="w-full bg-ink border border-white/10 rounded-lg p-3 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-jobify">{{ old('cover_letter') }}</textarea>
              @error('cover_letter')
              <p class="text-rose-400 text-xs mt-1">{{ $message }}</p>
              @enderror
            </div>

            <button type="submit"
              class="w-full bg-jobify text-white text-sm font-semibold py-2.5 rounded-xl hover:bg-jobify/80 transition">
              <i class="fa-solid fa-paper-plane mr-1.5"></i> Submit application
            </button>
          </form>
          @endif
        @else
        <p class="text-sm text-gray-400 mt-3">Sign in to upload your CV and apply for this role.</p>
        <a href="/login"
          class="mt-4 inline-flex w-full items-center justify-center gap-2 bg-jobify text-white text-sm font-semibold py-2.5 rounded-xl hover:bg-jobify/80 transition">
          Login to apply
        </a>
        <a href="/register"
          class="mt-2 inline-flex w-full items-center justify-center gap-2 bg-pill text-gray-200 text-sm font-semibold py-2.5 rounded-xl hover:bg-white/10 transition">
          Create an account
        </a>
        @endauth
      </x-card>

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

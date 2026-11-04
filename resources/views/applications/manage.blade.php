<x-layout>
  <a href="/listings/manage" class="inline-flex items-center gap-2 text-sm text-gray-400 hover:text-white mt-8 mb-4 transition">
    <i class="fa-solid fa-arrow-left"></i> Back to manage jobs
  </a>

  <x-card class="p-6 sm:p-8">
    <div class="flex flex-col sm:flex-row sm:items-center gap-4 pb-6 border-b border-white/10">
      <div class="w-14 h-14 shrink-0 rounded-xl bg-white grid place-items-center overflow-hidden">
        @if($listing->display_logo_url)
        <img src="{{ $listing->display_logo_url }}" alt="{{ $listing->company }}" class="w-full h-full object-contain p-2" />
        @else
        <span class="text-jobify text-xl font-black">{{ strtoupper(substr($listing->company, 0, 1)) }}</span>
        @endif
      </div>
      <div class="min-w-0 flex-1">
        <h1 class="text-2xl font-bold text-white truncate">Applications</h1>
        <p class="text-sm text-gray-400 mt-1">
          {{ $listing->title }} <span class="text-gray-600">·</span> {{ $listing->company }}
        </p>
      </div>
      <div class="flex items-center gap-2">
        <span class="inline-flex items-center gap-2 bg-pill text-gray-300 text-xs font-medium px-3 py-2 rounded-lg">
          <span class="w-2 h-2 rounded-full bg-jobify"></span>
          {{ $applications->count() }} {{ $applications->count() === 1 ? 'applicant' : 'applicants' }}
        </span>
        <a href="/listings/{{ $listing->id }}"
          class="inline-flex items-center gap-2 bg-pill text-gray-300 text-xs font-medium px-3 py-2 rounded-lg hover:text-white transition">
          View job
        </a>
      </div>
    </div>

    <div>
      @forelse($applications as $application)
      <div class="py-6 border-b border-white/10 last:border-b-0 last:pb-0">
        <div class="flex flex-col lg:flex-row lg:items-start gap-5">
          <div class="w-11 h-11 shrink-0 rounded-full bg-jobify/15 border border-jobify/30 grid place-items-center text-jobify font-bold">
            {{ strtoupper(substr($application->user->name, 0, 1)) }}
          </div>

          <div class="flex-1 min-w-0">
            <div class="flex flex-wrap items-center gap-2">
              <h2 class="font-bold text-white">{{ $application->user->name }}</h2>
              <x-status-badge :status="$application->status" />
            </div>

            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-gray-500 mt-1.5">
              <a href="mailto:{{ $application->user->email }}" class="text-gray-400 hover:text-jobify transition">
                <i class="fa-solid fa-envelope mr-1"></i>{{ $application->user->email }}
              </a>
              <span><i class="fa-regular fa-calendar mr-1"></i>Applied {{ $application->created_at->format('M j, Y \a\t g:i A') }}</span>
            </div>

            @if($application->cover_letter)
            <div class="mt-4 bg-ink border border-white/5 rounded-xl p-4 text-sm text-gray-300 leading-relaxed whitespace-pre-line">{{ $application->cover_letter }}</div>
            @endif

            <a href="/applications/{{ $application->id }}/cv"
              class="inline-flex items-center gap-2 mt-4 bg-pill text-gray-200 text-xs font-semibold px-3 py-2 rounded-lg hover:bg-jobify hover:text-white transition">
              <i class="fa-solid fa-file-arrow-down"></i> Download CV
            </a>
          </div>

          <form method="POST" action="/applications/{{ $application->id }}/status"
            class="flex items-center gap-2 shrink-0">
            @csrf
            @method('PATCH')
            <label for="status-{{ $application->id }}" class="sr-only">Application status</label>
            <select id="status-{{ $application->id }}" name="status"
              class="bg-ink border border-white/10 rounded-lg px-3 py-2 text-xs text-white focus:outline-none focus:border-jobify">
              @foreach(\App\Models\Application::STATUSES as $value => $label)
              <option value="{{ $value }}" @selected($application->status === $value)>{{ $label }}</option>
              @endforeach
            </select>
            <button type="submit"
              class="bg-jobify text-white text-xs font-semibold px-4 py-2 rounded-lg hover:bg-jobify/80 transition">
              Update
            </button>
          </form>
        </div>
      </div>
      @empty
      <div class="py-12 text-center">
        <div class="w-14 h-14 mx-auto rounded-2xl bg-pill grid place-items-center text-jobify text-xl">
          <i class="fa-solid fa-inbox"></i>
        </div>
        <h2 class="text-lg font-bold text-white mt-4">No applications yet</h2>
        <p class="text-sm text-gray-500 mt-1">When candidates apply with their CV, they will show up here.</p>
      </div>
      @endforelse
    </div>
  </x-card>
</x-layout>

<x-layout>
  <section class="pt-12 pb-6 flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
    <div>
      <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">Manage Jobs</h1>
      <p class="text-sm text-gray-500 mt-2">Review your listings, edit roles, and manage incoming applications.</p>
    </div>
    <a href="/listings/create"
      class="inline-flex items-center justify-center gap-2 bg-jobify text-white text-sm font-semibold px-4 py-2.5 rounded-xl hover:bg-jobify/80 transition">
      <i class="fa-solid fa-plus text-xs"></i> Post a job
    </a>
  </section>

  <div class="space-y-4">
    @forelse($listings as $listing)
    <div class="bg-panel border border-white/5 rounded-2xl p-5 sm:p-6 hover:border-white/10 transition">
      <div class="flex flex-col lg:flex-row lg:items-center gap-5">
        <div class="flex items-center gap-4 min-w-0 flex-1">
          <div class="w-14 h-14 shrink-0 rounded-xl bg-white grid place-items-center overflow-hidden">
            @if($listing->display_logo_url)
            <img src="{{ $listing->display_logo_url }}" alt="{{ $listing->company }}" class="w-full h-full object-contain p-2" />
            @else
            <span class="text-jobify text-xl font-black">{{ strtoupper(substr($listing->company, 0, 1)) }}</span>
            @endif
          </div>
          <div class="min-w-0">
            <a href="/listings/{{ $listing->id }}" class="block font-bold text-white hover:text-jobify transition truncate">
              {{ $listing->title }}
            </a>
            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-gray-500 mt-1">
              <span>{{ $listing->company }}</span>
              <span><i class="fa-solid fa-location-dot mr-1"></i>{{ $listing->location }}</span>
              <span>Posted {{ $listing->created_at->diffForHumans() }}</span>
            </div>
          </div>
        </div>

        <div class="flex flex-wrap items-center gap-2">
          <a href="/listings/{{ $listing->id }}/applications"
            class="inline-flex items-center gap-2 bg-pill text-gray-200 text-xs font-semibold px-3 py-2 rounded-lg hover:bg-jobify hover:text-white transition">
            <i class="fa-solid fa-users text-[11px]"></i>
            Applications
            <span class="bg-ink/60 text-gray-300 text-[10px] font-bold px-1.5 py-0.5 rounded">{{ $listing->applications_count }}</span>
          </a>
          <a href="/listings/{{ $listing->id }}/edit"
            class="inline-flex items-center gap-2 bg-pill text-gray-200 text-xs font-semibold px-3 py-2 rounded-lg hover:bg-jobify hover:text-white transition">
            <i class="fa-solid fa-pen-to-square text-[11px]"></i> Edit
          </a>
          <form method="POST" action="/listings/{{ $listing->id }}" onsubmit="return confirm('Delete this listing?');">
            @csrf
            @method('DELETE')
            <button type="submit"
              class="inline-flex items-center gap-2 text-xs font-semibold text-rose-400 hover:text-rose-300 px-3 py-2 rounded-lg hover:bg-rose-400/10 transition">
              <i class="fa-solid fa-trash text-[11px]"></i> Delete
            </button>
          </form>
        </div>
      </div>
    </div>
    @empty
    <x-card class="p-12 text-center">
      <div class="w-14 h-14 mx-auto rounded-2xl bg-pill grid place-items-center text-jobify text-xl">
        <i class="fa-solid fa-briefcase"></i>
      </div>
      <h2 class="text-lg font-bold text-white mt-4">No listings yet</h2>
      <p class="text-sm text-gray-500 mt-1">Post your first job to start receiving applications.</p>
      <a href="/listings/create"
        class="inline-flex items-center gap-2 mt-5 bg-jobify text-white text-sm font-semibold px-5 py-2.5 rounded-xl hover:bg-jobify/80 transition">
        <i class="fa-solid fa-plus text-xs"></i> Post a job
      </a>
    </x-card>
    @endforelse
  </div>
</x-layout>

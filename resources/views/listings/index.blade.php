<x-layout>
  @include('partials._hero')
  @include('partials._search')

  <section id="find-jobs">
    <h2 class="flex items-center gap-2 text-sm font-semibold text-white mb-4">
      <span class="w-2.5 h-2.5 rounded-[2px] bg-white"></span> Find Jobs
    </h2>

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

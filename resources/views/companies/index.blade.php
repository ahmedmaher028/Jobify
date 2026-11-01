<x-layout>
  <section class="pt-12 pb-6">
    <h1 class="text-3xl sm:text-4xl font-bold tracking-tight text-white">Companies</h1>
    <p class="text-sm text-gray-500 mt-2">Explore teams hiring on Jobify and find where you belong.</p>
  </section>

  <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
    @forelse($companies as $company)
    <a href="/companies/{{ $company->slug }}"
      class="group bg-panel border border-white/5 rounded-2xl p-5 hover:border-jobify transition">
      <div class="flex items-start gap-4">
        <div class="w-14 h-14 shrink-0 rounded-xl bg-white grid place-items-center overflow-hidden">
          @if($company->logo_url)
          <img src="{{ $company->logo_url }}" alt="{{ $company->name }}" class="w-full h-full object-contain p-2" />
          @else
          <span class="text-jobify text-xl font-black">{{ strtoupper(substr($company->name, 0, 1)) }}</span>
          @endif
        </div>
        <div class="min-w-0">
          <h2 class="font-bold text-white group-hover:text-jobify transition truncate">{{ $company->name }}</h2>
          <p class="text-xs text-gray-500">{{ $company->industry ?? 'Company' }}</p>
          <p class="text-xs text-gray-500 mt-0.5">
            <i class="fa-solid fa-location-dot mr-1"></i>{{ $company->location ?? 'Remote' }}
          </p>
        </div>
      </div>

      <p class="text-sm text-gray-400 mt-4">{{ $company->description }}</p>

      <div class="mt-4 flex items-center justify-between gap-3 text-xs">
        <span class="bg-pill text-gray-300 px-3 py-1.5 rounded-lg">
          {{ $company->listings_count }} open {{ $company->listings_count === 1 ? 'job' : 'jobs' }}
        </span>
        <span class="text-jobify font-semibold group-hover:text-white transition">
          View profile <i class="fa-solid fa-arrow-right ml-1"></i>
        </span>
      </div>
    </a>
    @empty
    <p class="text-gray-500">No companies yet.</p>
    @endforelse
  </div>
</x-layout>

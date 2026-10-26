<form action="/" class="max-w-2xl mx-auto mb-12">
  <div class="relative">
    <input type="text" name="search" value="{{ request('search') }}"
      class="w-full h-14 bg-panel border border-white/5 rounded-xl pl-5 pr-16 text-sm text-white placeholder-gray-500 focus:outline-none focus:border-jobify transition"
      placeholder="I'm looking for..." />
    <button type="submit" aria-label="Search"
      class="absolute top-1/2 right-2 -translate-y-1/2 w-10 h-10 rounded-lg bg-white text-ink grid place-items-center hover:bg-gray-200 transition">
      <i class="fa-solid fa-magnifying-glass text-sm"></i>
    </button>
  </div>
</form>

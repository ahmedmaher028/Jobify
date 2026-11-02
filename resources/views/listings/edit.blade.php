<x-layout>
  <x-card class="p-8 sm:p-10 max-w-lg mx-auto mt-12">
    <header class="text-center">
      <h2 class="text-2xl font-bold mb-1">Edit Job</h2>
      <p class="mb-6 text-sm text-gray-400">Edit: {{$listing->title}}</p>
    </header>

    <form method="POST" action="/listings/{{$listing->id}}" enctype="multipart/form-data">
      @csrf
      @method('PUT')
      <div class="mb-6">
        <label for="company" class="inline-block text-sm text-gray-300 mb-2">Company Name</label>
        <input type="text"
          class="bg-ink border border-white/10 rounded-lg p-3 w-full text-white placeholder-gray-600 focus:outline-none focus:border-jobify"
          name="company" value="{{$listing->company}}" />

        @error('company')
        <p class="text-red-400 text-xs mt-1">{{$message}}</p>
        @enderror
        <p class="text-[11px] text-gray-500 mt-2">
          <i class="fa-solid fa-circle-info mr-1 text-jobify"></i> The listing will be linked to the matching company profile automatically.
        </p>
      </div>

      <div class="mb-6">
        <label for="title" class="inline-block text-sm text-gray-300 mb-2">Job Title</label>
        <input type="text"
          class="bg-ink border border-white/10 rounded-lg p-3 w-full text-white placeholder-gray-600 focus:outline-none focus:border-jobify"
          name="title" placeholder="Example: Senior Laravel Developer" value="{{$listing->title}}" />

        @error('title')
        <p class="text-red-400 text-xs mt-1">{{$message}}</p>
        @enderror
      </div>

      <div class="mb-6">
        <label for="location" class="inline-block text-sm text-gray-300 mb-2">Job Location</label>
        <input type="text"
          class="bg-ink border border-white/10 rounded-lg p-3 w-full text-white placeholder-gray-600 focus:outline-none focus:border-jobify"
          name="location" placeholder="Example: Remote, Boston MA, etc" value="{{$listing->location}}" />

        @error('location')
        <p class="text-red-400 text-xs mt-1">{{$message}}</p>
        @enderror
      </div>

      <div class="mb-6">
        <label for="email" class="inline-block text-sm text-gray-300 mb-2">
          Contact Email
        </label>
        <input type="text"
          class="bg-ink border border-white/10 rounded-lg p-3 w-full text-white placeholder-gray-600 focus:outline-none focus:border-jobify"
          name="email" value="{{$listing->email}}" />

        @error('email')
        <p class="text-red-400 text-xs mt-1">{{$message}}</p>
        @enderror
      </div>

      <div class="mb-6">
        <label for="website" class="inline-block text-sm text-gray-300 mb-2">
          Website/Application URL
        </label>
        <input type="text"
          class="bg-ink border border-white/10 rounded-lg p-3 w-full text-white placeholder-gray-600 focus:outline-none focus:border-jobify"
          name="website" value="{{$listing->website}}" />

        @error('website')
        <p class="text-red-400 text-xs mt-1">{{$message}}</p>
        @enderror
      </div>

      <div class="mb-6">
        <label for="tags" class="inline-block text-sm text-gray-300 mb-2">
          Tags (Comma Separated)
        </label>
        <input type="text"
          class="bg-ink border border-white/10 rounded-lg p-3 w-full text-white placeholder-gray-600 focus:outline-none focus:border-jobify"
          name="tags" placeholder="Example: Laravel, Backend, Postgres, etc" value="{{$listing->tags}}" />

        @error('tags')
        <p class="text-red-400 text-xs mt-1">{{$message}}</p>
        @enderror
      </div>

      <div class="mb-6">
        <label for="logo" class="inline-block text-sm text-gray-300 mb-2">
          Company Logo
        </label>
        <input type="file"
          class="bg-ink border border-white/10 rounded-lg p-3 w-full text-sm text-gray-400 file:mr-4 file:py-1.5 file:px-3 file:rounded-md file:border-0 file:bg-pill file:text-gray-200 file:text-xs hover:file:bg-jobify/20"
          name="logo" />

        <div class="w-24 h-24 rounded-xl bg-white grid place-items-center overflow-hidden mt-4">
          @if($listing->display_logo_url)
          <img class="w-full h-full object-contain p-2" src="{{ $listing->display_logo_url }}" alt="{{ $listing->company }}" />
          @else
          <span class="text-jobify text-3xl font-black">{{ strtoupper(substr($listing->company, 0, 1)) }}</span>
          @endif
        </div>

        @error('logo')
        <p class="text-red-400 text-xs mt-1">{{$message}}</p>
        @enderror
      </div>

      <div class="mb-6">
        <label for="description" class="inline-block text-sm text-gray-300 mb-2">
          Job Description
        </label>
        <textarea
          class="bg-ink border border-white/10 rounded-lg p-3 w-full text-white placeholder-gray-600 focus:outline-none focus:border-jobify"
          name="description" rows="10"
          placeholder="Include tasks, requirements, salary, etc">{{$listing->description}}</textarea>

        @error('description')
        <p class="text-red-400 text-xs mt-1">{{$message}}</p>
        @enderror
      </div>

      <div class="mb-2 flex items-center">
        <button class="bg-jobify text-white rounded-lg py-2.5 px-5 font-semibold hover:bg-jobify/80 transition">
          Update Job
        </button>

        <a href="/" class="text-gray-400 hover:text-white ml-4 transition"> Back </a>
      </div>
    </form>
  </x-card>
</x-layout>

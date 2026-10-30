<x-layout>
  <x-card class="p-8 sm:p-10 max-w-lg mx-auto mt-12">
    <header class="text-center">
      <h2 class="text-2xl font-bold mb-1">Register</h2>
      <p class="mb-6 text-sm text-gray-400">Create an account to post jobs</p>
    </header>

    <form method="POST" action="/users">
      @csrf
      <div class="mb-6">
        <label for="name" class="inline-block text-sm text-gray-300 mb-2"> Name </label>
        <input type="text"
          class="bg-ink border border-white/10 rounded-lg p-3 w-full text-white placeholder-gray-600 focus:outline-none focus:border-jobify"
          name="name" value="{{old('name')}}" />

        @error('name')
        <p class="text-red-400 text-xs mt-1">{{$message}}</p>
        @enderror
      </div>

      <div class="mb-6">
        <label for="email" class="inline-block text-sm text-gray-300 mb-2">Email</label>
        <input type="email"
          class="bg-ink border border-white/10 rounded-lg p-3 w-full text-white placeholder-gray-600 focus:outline-none focus:border-jobify"
          name="email" value="{{old('email')}}" />

        @error('email')
        <p class="text-red-400 text-xs mt-1">{{$message}}</p>
        @enderror
      </div>

      <div class="mb-6">
        <label for="password" class="inline-block text-sm text-gray-300 mb-2">
          Password
        </label>
        <input type="password"
          class="bg-ink border border-white/10 rounded-lg p-3 w-full text-white placeholder-gray-600 focus:outline-none focus:border-jobify"
          name="password" value="{{old('password')}}" />

        @error('password')
        <p class="text-red-400 text-xs mt-1">{{$message}}</p>
        @enderror
      </div>

      <div class="mb-6">
        <label for="password2" class="inline-block text-sm text-gray-300 mb-2">
          Confirm Password
        </label>
        <input type="password"
          class="bg-ink border border-white/10 rounded-lg p-3 w-full text-white placeholder-gray-600 focus:outline-none focus:border-jobify"
          name="password_confirmation" value="{{old('password_confirmation')}}" />

        @error('password_confirmation')
        <p class="text-red-400 text-xs mt-1">{{$message}}</p>
        @enderror
      </div>

      <div class="mb-6">
        <button type="submit" class="bg-jobify text-white rounded-lg py-2.5 px-5 font-semibold hover:bg-jobify/80 transition">
          Sign Up
        </button>
      </div>

      <div class="mt-8 text-sm text-gray-400">
        <p>
          Already have an account?
          <a href="/login" class="text-jobify hover:text-white transition">Login</a>
        </p>
      </div>
    </form>
  </x-card>
</x-layout>

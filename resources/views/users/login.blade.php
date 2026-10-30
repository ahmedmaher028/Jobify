<x-layout>
  <x-card class="p-8 sm:p-10 max-w-lg mx-auto mt-12">
    <header class="text-center">
      <h2 class="text-2xl font-bold mb-1">Login</h2>
      <p class="mb-6 text-sm text-gray-400">Log into your account to post jobs</p>
    </header>

    <form method="POST" action="/users/authenticate">
      @csrf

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
        <button type="submit" class="bg-jobify text-white rounded-lg py-2.5 px-5 font-semibold hover:bg-jobify/80 transition">
          Sign In
        </button>
      </div>

      <div class="mt-8 text-sm text-gray-400">
        <p>
          Don't have an account?
          <a href="/register" class="text-jobify hover:text-white transition">Register</a>
        </p>
      </div>
    </form>
  </x-card>
</x-layout>

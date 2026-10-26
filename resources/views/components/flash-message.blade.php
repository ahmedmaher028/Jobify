@if(session()->has('message'))
<div x-data="{show: true}" x-init="setTimeout(() => show = false, 3000)" x-show="show"
  class="fixed top-4 left-1/2 z-50 -translate-x-1/2 bg-jobify text-white text-sm font-medium px-8 py-3 rounded-xl shadow-2xl shadow-jobify/20">
  <p>
    {{session('message')}}
  </p>
</div>
@endif

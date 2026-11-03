@props(['status'])

@php
  $classes = [
    'pending' => 'border-amber-400/20 bg-amber-400/10 text-amber-300',
    'reviewed' => 'border-sky-400/20 bg-sky-400/10 text-sky-300',
    'interview' => 'border-violet-400/20 bg-violet-400/10 text-violet-300',
    'offered' => 'border-emerald-400/20 bg-emerald-400/10 text-emerald-300',
    'rejected' => 'border-rose-400/20 bg-rose-400/10 text-rose-300',
  ][$status] ?? 'border-white/10 bg-pill text-gray-300';
  $label = \App\Models\Application::STATUSES[$status] ?? ucfirst($status);
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 text-[11px] font-semibold {$classes}"]) }}>
  <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
  {{ $label }}
</span>

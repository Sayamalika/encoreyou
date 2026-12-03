@php
    $compact = $compact ?? false;
    $locale = strtoupper(app()->getLocale());
    $next = app()->getLocale() === 'id' ? 'en' : 'id';
    $href = Route::has('lang.switch') ? route('lang.switch', $next) : '#';
@endphp

<a href="{{ $href }}" aria-label="Ganti bahasa (saat ini {{ $locale }})"
   class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-lg font-bold text-[#ECE9F1] transition-colors hover:bg-[#6D5D7D]/45
          {{ $compact ? 'h-11 px-2.5 text-xs' : 'h-10 px-2.5 text-sm' }}">
    <svg class="h-4 w-4 text-[#A996BC]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg>
    <span>{{ $locale }}</span>
</a>

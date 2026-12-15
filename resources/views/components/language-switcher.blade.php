@php
    $current = app()->getLocale();
@endphp
<div class="inline-flex items-center rounded-xl border border-edge bg-card text-sm overflow-hidden shadow-sm">
    <a href="{{ route('locale.switch', 'km') }}"
       class="px-3 py-1.5 transition {{ $current === 'km' ? 'bg-ink text-white dark:bg-white dark:text-[#1d1d1f]' : 'text-muted hover:bg-chip' }}">
        ខ្មែរ
    </a>
    <a href="{{ route('locale.switch', 'en') }}"
       class="px-3 py-1.5 transition {{ $current === 'en' ? 'bg-ink text-white dark:bg-white dark:text-[#1d1d1f]' : 'text-muted hover:bg-chip' }}">
        EN
    </a>
</div>

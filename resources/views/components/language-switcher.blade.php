@php
    $current = app()->getLocale();
@endphp
<div class="inline-flex items-center rounded-xl border border-[#e8e8ed] bg-white text-sm overflow-hidden shadow-sm">
    <a href="{{ route('locale.switch', 'km') }}"
       class="px-3 py-1.5 transition {{ $current === 'km' ? 'bg-[#1d1d1f] text-white' : 'text-[#6e6e73] hover:bg-[#f5f5f7]' }}">
        ខ្មែរ
    </a>
    <a href="{{ route('locale.switch', 'en') }}"
       class="px-3 py-1.5 transition {{ $current === 'en' ? 'bg-[#1d1d1f] text-white' : 'text-[#6e6e73] hover:bg-[#f5f5f7]' }}">
        EN
    </a>
</div>

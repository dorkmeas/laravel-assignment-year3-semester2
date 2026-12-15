@php
    $current = app()->getLocale();
@endphp
<div class="inline-flex items-center rounded-lg border border-slate-200 bg-white text-sm overflow-hidden">
    <a href="{{ route('locale.switch', 'km') }}"
       class="px-3 py-1.5 {{ $current === 'km' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-50' }}">
        ខ្មែរ
    </a>
    <a href="{{ route('locale.switch', 'en') }}"
       class="px-3 py-1.5 {{ $current === 'en' ? 'bg-slate-900 text-white' : 'text-slate-600 hover:bg-slate-50' }}">
        EN
    </a>
</div>

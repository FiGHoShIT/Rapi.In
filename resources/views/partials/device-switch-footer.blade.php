@unless(str_contains((string) request()->userAgent(), \App\Services\DeviceDetector::ANDROID_APP_UA_TOKEN))
<div class="w-full py-3 px-4 border-t border-[#E2E8F0] bg-white/80 text-center">
    <a href="{{ request()->fullUrlWithQuery(['device' => 'desktop']) }}"
       class="inline-flex items-center justify-center gap-1.5 text-xs font-semibold text-[#64748B] hover:text-[#0077CC] transition-colors">
        <span class="material-symbols-outlined text-[15px]">desktop_windows</span>
        <span>Buka Versi Desktop</span>
    </a>
</div>
@endunless

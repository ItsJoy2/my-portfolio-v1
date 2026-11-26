<div data-language-switcher class="inline-flex items-center gap-1 rounded-full border border-white/10 bg-white/[0.04] p-1 text-xs font-semibold" aria-label="{{ __('Language') }}">
    <a href="{{ request()->fullUrlWithQuery(['lang' => 'en']) }}"
       @class(['rounded-full px-3 py-1.5 transition-colors', 'bg-brand-500/25 text-white' => app()->getLocale() === 'en', 'text-slate-400 hover:text-white' => app()->getLocale() !== 'en'])
       lang="en" hreflang="en" @if (app()->getLocale() === 'en') aria-current="true" @endif>EN</a>
    <a href="{{ request()->fullUrlWithQuery(['lang' => 'bn']) }}"
       @class(['rounded-full px-3 py-1.5 transition-colors', 'bg-brand-500/25 text-white' => app()->getLocale() === 'bn', 'text-slate-400 hover:text-white' => app()->getLocale() !== 'bn'])
       lang="bn" hreflang="bn" @if (app()->getLocale() === 'bn') aria-current="true" @endif>বাংলা</a>
</div>

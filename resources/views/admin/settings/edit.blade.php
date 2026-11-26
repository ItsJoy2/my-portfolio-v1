@extends('admin.layouts.app')

@section('title', 'Site settings')

@section('content')
    <div class="mb-8"><p class="text-sm font-semibold uppercase tracking-[0.2em] text-cyan-300">Configuration</p><h1 class="mt-2 text-3xl font-semibold text-white">Site settings</h1></div>
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="max-w-4xl space-y-8">
        @csrf
        @method('PUT')
        <section class="grid gap-5 rounded-2xl border border-white/10 bg-slate-900 p-6 sm:grid-cols-2 sm:p-8">
            <div class="sm:col-span-2"><h2 class="text-lg font-semibold text-white">Site identity & brand assets</h2></div>
            <div class="form-label space-y-3 sm:col-span-2">
                Logo image
                <img src="{{ $settings->logo_path ? asset('storage/'.$settings->logo_path) : asset('assets/itsjoy-logo-dark.png') }}"
                    alt="{{ $settings->site_title }} logo preview" class="h-16 max-w-56 rounded-lg bg-slate-950 p-2 object-contain">
                @if ($settings->logo_path)
                    <label class="flex items-center gap-2 text-sm font-normal text-slate-300">
                        <input type="hidden" name="remove_logo" value="0">
                        <input class="size-4 rounded border-white/20 bg-slate-950 text-rose-300 focus:ring-rose-300" type="checkbox" name="remove_logo" value="1">
                        Use the default logo
                    </label>
                @endif
                <input class="form-input" type="file" name="logo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                <span class="text-xs font-normal text-slate-400">Upload JPG, PNG, or WebP up to 2 MB. If no custom logo is set, the default image in public/assets is used; text is the final fallback.</span>
                @error('logo')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="form-label space-y-3 sm:col-span-2">
                Favicon
                <img src="{{ $settings->favicon_path ? asset('storage/'.$settings->favicon_path) : asset('assets/itsjoy-icon.png') }}"
                    alt="{{ $settings->site_title }} favicon preview" class="size-12 rounded-lg bg-slate-950 p-1 object-contain">
                @if ($settings->favicon_path)
                    <label class="flex items-center gap-2 text-sm font-normal text-slate-300">
                        <input type="hidden" name="remove_favicon" value="0">
                        <input class="size-4 rounded border-white/20 bg-slate-950 text-rose-300 focus:ring-rose-300" type="checkbox" name="remove_favicon" value="1">
                        Use the default favicon
                    </label>
                @endif
                <input class="form-input" type="file" name="favicon" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                <span class="text-xs font-normal text-slate-400">Upload JPG, PNG, or WebP up to 2 MB. If no custom favicon is set, the default icon in public/assets is used.</span>
                @error('favicon')<span class="form-error">{{ $message }}</span>@enderror
            </div>
            <div class="sm:col-span-2"><h2 class="text-lg font-semibold text-white">Site identity</h2></div>
            <label class="form-label">Site title (English)<input class="form-input" name="site_title" value="{{ old('site_title', $settings->site_title) }}" required maxlength="160"></label>
            <label class="form-label">সাইটের নাম (বাংলা)<input class="form-input" name="site_title_bn" value="{{ old('site_title_bn', $settings->site_title_bn) }}" maxlength="160"></label>
            <label class="form-label">Meta description (English)<textarea class="form-input min-h-24" name="meta_description" maxlength="320">{{ old('meta_description', $settings->meta_description) }}</textarea></label>
            <label class="form-label">মেটা বিবরণ (বাংলা)<textarea class="form-input min-h-24" name="meta_description_bn" maxlength="320">{{ old('meta_description_bn', $settings->meta_description_bn) }}</textarea></label>
        </section>
        <section class="grid gap-5 rounded-2xl border border-white/10 bg-slate-900 p-6 sm:grid-cols-2 sm:p-8">
            <div class="sm:col-span-2"><h2 class="text-lg font-semibold text-white">Hero section</h2></div>
            <label class="form-label">Intro label (English)<input class="form-input" name="hero_kicker" value="{{ old('hero_kicker', $settings->hero_kicker) }}" maxlength="120"></label>
            <label class="form-label">পরিচিতি লেবেল (বাংলা)<input class="form-input" name="hero_kicker_bn" value="{{ old('hero_kicker_bn', $settings->hero_kicker_bn) }}" maxlength="120"></label>
            <label class="form-label">Heading (English)<input class="form-input" name="hero_heading" value="{{ old('hero_heading', $settings->hero_heading) }}" maxlength="180"></label>
            <label class="form-label">শিরোনাম (বাংলা)<input class="form-input" name="hero_heading_bn" value="{{ old('hero_heading_bn', $settings->hero_heading_bn) }}" maxlength="180"></label>
            <label class="form-label">Role / title (English)<input class="form-input" name="hero_role" value="{{ old('hero_role', $settings->hero_role) }}" maxlength="180"></label>
            <label class="form-label">পদবি (বাংলা)<input class="form-input" name="hero_role_bn" value="{{ old('hero_role_bn', $settings->hero_role_bn) }}" maxlength="180"></label>
            <label class="form-label">Subheading (English)<textarea class="form-input min-h-24" name="hero_subheading" maxlength="1000">{{ old('hero_subheading', $settings->hero_subheading) }}</textarea></label>
            <label class="form-label">সংক্ষিপ্ত পরিচিতি (বাংলা)<textarea class="form-input min-h-24" name="hero_subheading_bn" maxlength="1000">{{ old('hero_subheading_bn', $settings->hero_subheading_bn) }}</textarea></label>
        </section>
        <section class="grid gap-5 rounded-2xl border border-white/10 bg-slate-900 p-6 sm:grid-cols-2 sm:p-8">
            <div class="sm:col-span-2"><h2 class="text-lg font-semibold text-white">About section</h2></div>
            <label class="form-label">Heading (English)<input class="form-input" name="about_heading" value="{{ old('about_heading', $settings->about_heading) }}" maxlength="180"></label>
            <label class="form-label">শিরোনাম (বাংলা)<input class="form-input" name="about_heading_bn" value="{{ old('about_heading_bn', $settings->about_heading_bn) }}" maxlength="180"></label>
            <label class="form-label">About text (English)<textarea class="form-input min-h-40" name="about_content" rows="6" maxlength="10000">{{ old('about_content', $settings->about_content) }}</textarea></label>
            <label class="form-label">পরিচিতি (বাংলা)<textarea class="form-input min-h-40" name="about_content_bn" rows="6" maxlength="10000">{{ old('about_content_bn', $settings->about_content_bn) }}</textarea></label>
        </section>
        <section class="grid gap-5 rounded-2xl border border-white/10 bg-slate-900 p-6 sm:grid-cols-2 sm:p-8">
            <div class="sm:col-span-2"><h2 class="text-lg font-semibold text-white">Contact details</h2></div>
            <label class="form-label">Contact email<input class="form-input" type="email" name="contact_email" value="{{ old('contact_email', $settings->contact_email) }}" maxlength="254"></label>
            <label class="form-label">Phone<input class="form-input" name="contact_phone" value="{{ old('contact_phone', $settings->contact_phone) }}" maxlength="60"></label>
            <label class="form-label">Location<input class="form-input" name="contact_location" value="{{ old('contact_location', $settings->contact_location) }}" maxlength="160"></label>
            <label class="form-label">GitHub URL<input class="form-input" type="url" name="github_url" value="{{ old('github_url', $settings->github_url) }}"></label>
            <label class="form-label">LinkedIn URL<input class="form-input" type="url" name="linkedin_url" value="{{ old('linkedin_url', $settings->linkedin_url) }}"></label>
            <label class="form-label">Facebook URL<input class="form-input" type="url" name="facebook_url" value="{{ old('facebook_url', $settings->facebook_url) }}"></label>
            <label class="form-label">Instagram URL<input class="form-input" type="url" name="instagram_url" value="{{ old('instagram_url', $settings->instagram_url) }}"></label>
            <label class="form-label">Telegram URL<input class="form-input" type="url" name="telegram_url" value="{{ old('telegram_url', $settings->telegram_url) }}"></label>
            <label class="form-label">WhatsApp URL<input class="form-input" type="url" name="whatsapp_url" value="{{ old('whatsapp_url', $settings->whatsapp_url) }}"></label>
            <label class="form-label">WhatsApp business number
                <input class="form-input" type="tel" name="whatsapp_business_number" value="{{ old('whatsapp_business_number', $settings->whatsapp_business_number) }}" placeholder="+8801XXXXXXXXX" maxlength="16">
                <span class="text-xs font-normal text-slate-400">Used to create a pre-filled WhatsApp link when visitors request a human.</span>
            </label>
        </section>
        <section class="grid gap-5 rounded-2xl border border-cyan-300/15 bg-slate-900 p-6 sm:grid-cols-2 sm:p-8">
            <div class="sm:col-span-2">
                <h2 class="text-lg font-semibold text-white">AI chat assistant</h2>
                <p class="mt-2 text-sm leading-6 text-slate-400">API credentials are encrypted before storage and are never shown again after saving. Handoff email notifications use the contact email above; pending handoffs also appear in Live chats.</p>
            </div>
            <input type="hidden" name="ai_chat_enabled" value="0">
            <label class="flex items-center gap-3 text-sm font-medium text-slate-200 sm:col-span-2">
                <input class="size-4 rounded border-white/20 bg-slate-950 text-cyan-300 focus:ring-cyan-300" type="checkbox" name="ai_chat_enabled" value="1" @checked(old('ai_chat_enabled', $settings->ai_chat_enabled))>
                Enable AI responses in the public chat
            </label>
            <label class="form-label">AI provider
                <select class="form-input" name="ai_provider">
                    <option value="openai" @selected(old('ai_provider', $settings->ai_provider) === 'openai')>OpenAI / ChatGPT</option>
                    <option value="gemini" @selected(old('ai_provider', $settings->ai_provider) === 'gemini')>Google Gemini</option>
                </select>
            </label>
            <div class="self-end text-sm text-slate-400">
                OpenAI key: {{ $settings->openai_api_key || config('services.openai.api_key') ? 'configured' : 'not configured' }}<br>
                Gemini key: {{ $settings->gemini_api_key || config('services.gemini.api_key') ? 'configured' : 'not configured' }}
            </div>
            <label class="form-label">OpenAI API key
                <input class="form-input" type="password" name="openai_api_key" autocomplete="new-password" maxlength="4096" placeholder="{{ $settings->openai_api_key ? 'Leave blank to keep the current key' : 'Enter an OpenAI API key' }}">
            </label>
            <label class="form-label">Gemini API key
                <input class="form-input" type="password" name="gemini_api_key" autocomplete="new-password" maxlength="4096" placeholder="{{ $settings->gemini_api_key ? 'Leave blank to keep the current key' : 'Enter a Gemini API key' }}">
            </label>
            <label class="flex items-center gap-3 text-sm text-slate-300">
                <input type="hidden" name="remove_openai_api_key" value="0">
                <input class="size-4 rounded border-white/20 bg-slate-950 text-rose-300 focus:ring-rose-300" type="checkbox" name="remove_openai_api_key" value="1">
                Remove saved OpenAI key
            </label>
            <label class="flex items-center gap-3 text-sm text-slate-300">
                <input type="hidden" name="remove_gemini_api_key" value="0">
                <input class="size-4 rounded border-white/20 bg-slate-950 text-rose-300 focus:ring-rose-300" type="checkbox" name="remove_gemini_api_key" value="1">
                Remove saved Gemini key
            </label>
        </section>
        <button class="rounded-xl bg-cyan-300 px-6 py-3 font-semibold text-slate-950 hover:bg-cyan-200" type="submit">Save settings</button>
    </form>
@endsection

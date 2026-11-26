<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\PortfolioContentCache;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class SettingController extends Controller
{
    public function edit(PortfolioContentCache $contentCache): View
    {
        $settings = Setting::query()->firstOrCreate([], [
            'site_title' => config('app.name', 'My Portfolio'),
        ]);

        if ($settings->wasRecentlyCreated) {
            $contentCache->invalidate();
        }

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request, PortfolioContentCache $contentCache): RedirectResponse
    {
        $data = $request->validate([
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
            'favicon' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
            'remove_favicon' => ['nullable', 'boolean'],
            'site_title' => ['required', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'hero_kicker' => ['nullable', 'string', 'max:120'],
            'hero_heading' => ['nullable', 'string', 'max:180'],
            'hero_role' => ['nullable', 'string', 'max:180'],
            'hero_subheading' => ['nullable', 'string', 'max:1000'],
            'about_heading' => ['nullable', 'string', 'max:180'],
            'about_content' => ['nullable', 'string', 'max:10000'],
            'contact_email' => ['nullable', 'email', 'max:254'],
            'contact_phone' => ['nullable', 'string', 'max:60'],
            'contact_location' => ['nullable', 'string', 'max:160'],
            'github_url' => ['nullable', 'url', 'regex:/^https?:\/\//i', 'max:2048'],
            'linkedin_url' => ['nullable', 'url', 'regex:/^https?:\/\//i', 'max:2048'],
            'facebook_url' => ['nullable', 'url', 'regex:/^https?:\/\//i', 'max:2048'],
            'instagram_url' => ['nullable', 'url', 'regex:/^https?:\/\//i', 'max:2048'],
            'telegram_url' => ['nullable', 'url', 'regex:/^https?:\/\//i', 'max:2048'],
            'whatsapp_url' => ['nullable', 'url', 'regex:/^https?:\/\//i', 'max:2048'],
            'whatsapp_business_number' => ['nullable', 'regex:/^\+?[1-9]\d{7,14}$/'],
            'site_title_bn' => ['nullable', 'string', 'max:160'],
            'meta_description_bn' => ['nullable', 'string', 'max:320'],
            'hero_kicker_bn' => ['nullable', 'string', 'max:120'],
            'hero_heading_bn' => ['nullable', 'string', 'max:180'],
            'hero_role_bn' => ['nullable', 'string', 'max:180'],
            'hero_subheading_bn' => ['nullable', 'string', 'max:1000'],
            'about_heading_bn' => ['nullable', 'string', 'max:180'],
            'about_content_bn' => ['nullable', 'string', 'max:10000'],
            'ai_chat_enabled' => ['sometimes', 'boolean'],
            'ai_provider' => ['sometimes', Rule::in(['openai', 'gemini'])],
            'openai_api_key' => ['nullable', 'string', 'max:4096'],
            'gemini_api_key' => ['nullable', 'string', 'max:4096'],
            'remove_openai_api_key' => ['nullable', 'boolean'],
            'remove_gemini_api_key' => ['nullable', 'boolean'],
        ]);

        $settings = Setting::query()->firstOrCreate([], ['site_title' => config('app.name', 'My Portfolio')]);
        $data['ai_chat_enabled'] = $data['ai_chat_enabled'] ?? $settings->ai_chat_enabled;
        $data['ai_provider'] = $data['ai_provider'] ?? $settings->ai_provider;

        $provider = $data['ai_provider'];
        $providerKeyField = $provider === 'gemini' ? 'gemini_api_key' : 'openai_api_key';
        $removeProviderKeyField = $provider === 'gemini' ? 'remove_gemini_api_key' : 'remove_openai_api_key';
        $environmentProviderKey = config("services.{$provider}.api_key");
        $providerKey = filled($data[$providerKeyField] ?? null)
            ? trim($data[$providerKeyField])
            : (($data[$removeProviderKeyField] ?? false) ? $environmentProviderKey : ($settings->{$providerKeyField} ?: $environmentProviderKey));

        if ($data['ai_chat_enabled'] && blank($providerKey)) {
            throw ValidationException::withMessages([
                $providerKeyField => 'Add an API key for the selected provider before enabling the AI assistant.',
            ]);
        }

        foreach (['openai', 'gemini'] as $providerName) {
            $keyField = "{$providerName}_api_key";
            $removeField = "remove_{$keyField}";

            if ($data[$removeField] ?? false) {
                $settings->{$keyField} = null;
            } elseif (filled($data[$keyField] ?? null)) {
                $settings->{$keyField} = trim($data[$keyField]);
            }

            unset($data[$keyField], $data[$removeField]);
        }

        $previousAssetPaths = [];
        $assetPaths = [];

        foreach (['logo', 'favicon'] as $assetField) {
            $pathField = "{$assetField}_path";
            $previousAssetPaths[$assetField] = $settings->{$pathField};
            $assetPaths[$assetField] = $settings->{$pathField};

            if ($request->hasFile($assetField)) {
                $storedPath = $request->file($assetField)->store('site', 'public');

                if (! is_string($storedPath)) {
                    throw new RuntimeException("The uploaded site {$assetField} could not be stored.");
                }

                $assetPaths[$assetField] = $storedPath;
            } elseif ($request->boolean("remove_{$assetField}")) {
                $assetPaths[$assetField] = null;
            }
        }

        unset($data['logo'], $data['remove_logo'], $data['favicon'], $data['remove_favicon']);
        $data['logo_path'] = $assetPaths['logo'];
        $data['favicon_path'] = $assetPaths['favicon'];

        $settings->update($data);

        foreach ($previousAssetPaths as $assetField => $previousPath) {
            if ($previousPath !== null && $previousPath !== $assetPaths[$assetField]) {
                Storage::disk('public')->delete($previousPath);
            }
        }

        $contentCache->invalidate();

        return to_route('admin.settings.edit')->with('status', 'Site settings saved.');
    }
}

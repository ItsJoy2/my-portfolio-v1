<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedContent;
use Database\Factories\SettingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'site_title',
    'logo_path',
    'favicon_path',
    'meta_description',
    'hero_kicker',
    'hero_heading',
    'hero_role',
    'hero_subheading',
    'about_heading',
    'about_content',
    'contact_email',
    'contact_phone',
    'contact_location',
    'github_url',
    'linkedin_url',
    'facebook_url',
    'instagram_url',
    'telegram_url',
    'whatsapp_url',
    'whatsapp_business_number',
    'ai_chat_enabled',
    'ai_provider',
    'openai_api_key',
    'gemini_api_key',
    'site_title_bn',
    'meta_description_bn',
    'hero_kicker_bn',
    'hero_heading_bn',
    'hero_role_bn',
    'hero_subheading_bn',
    'about_heading_bn',
    'about_content_bn',
])]
#[Hidden(['openai_api_key', 'gemini_api_key'])]
class Setting extends Model
{
    /** @use HasFactory<SettingFactory> */
    use HasFactory;

    use HasLocalizedContent;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'ai_chat_enabled' => 'boolean',
            'openai_api_key' => 'encrypted',
            'gemini_api_key' => 'encrypted',
        ];
    }
}

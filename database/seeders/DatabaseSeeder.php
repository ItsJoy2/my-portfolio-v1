<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\Setting;
use App\Models\Skill;
use App\Services\PortfolioContentCache;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(PortfolioContentCache $contentCache): void
    {
        $profile = [
            'site_title' => 'Joy Dey | Full Stack Developer',
            'meta_description' => 'Joy Dey, Full Stack Developer specializing in PHP, Laravel, and modern web applications.',
            'hero_kicker' => 'Open to opportunities',
            'hero_heading' => 'Joy Dey',
            'hero_role' => 'Full Stack Developer',
            'hero_subheading' => 'Passionate Full Stack Developer with expertise in building robust web applications, scalable backends, and modern user interfaces. Dedicated to writing clean code and turning complex ideas into seamless digital experiences.',
            'about_heading' => 'Who I am',
            'about_content' => "I build end-to-end web applications, from the server logic and database design to the interfaces people actually use. My work centers on dependable backends and front ends that feel fast and intentional.\n\nI care about clean, maintainable code and about solving the real problem behind a feature request. Whether it is an e-commerce platform, a digital wallet, or an organizational website, I focus on security, clarity, and a smooth user experience.",
            'github_url' => 'https://github.com/itsjoy2',
            'linkedin_url' => 'https://www.linkedin.com/in/imjoyaj/',
            'facebook_url' => 'https://www.facebook.com/imjoy.aj',
            'instagram_url' => 'https://www.instagram.com/imjoy.aj/',
            'telegram_url' => 'https://t.me/joy_aj',
            'whatsapp_url' => 'https://wa.me/itsjoy.aj',
        ];
        $profileBn = [
            'site_title_bn' => 'জয় দে | ফুল স্ট্যাক ডেভেলপার',
            'meta_description_bn' => 'জয় দে—PHP, Laravel এবং আধুনিক ওয়েব অ্যাপ্লিকেশনে বিশেষজ্ঞ ফুল স্ট্যাক ডেভেলপার।',
            'hero_kicker_bn' => 'নতুন কাজের সুযোগের জন্য প্রস্তুত',
            'hero_heading_bn' => 'জয় দে',
            'hero_role_bn' => 'ফুল স্ট্যাক ডেভেলপার',
            'hero_subheading_bn' => 'আমি এমন ওয়েব অ্যাপ্লিকেশন তৈরি করতে ভালোবাসি, যা নির্ভরযোগ্য ব্যাকএন্ড, দ্রুতগতির অভিজ্ঞতা এবং সহজ ব্যবহারকে একসঙ্গে নিয়ে আসে। পরিষ্কার কোড লিখে জটিল ধারণাকে কার্যকর ডিজিটাল সমাধানে রূপ দেওয়াই আমার লক্ষ্য।',
            'about_heading_bn' => 'আমি কে',
            'about_content_bn' => "সার্ভার লজিক ও ডেটাবেজ থেকে শুরু করে ব্যবহারকারীর প্রতিদিনের ইন্টারফেস—ওয়েব অ্যাপ্লিকেশনের প্রতিটি ধাপে কাজ করি। নির্ভরযোগ্য ব্যাকএন্ড এবং দ্রুত, সহজবোধ্য অভিজ্ঞতা তৈরি করাই আমার কাজের মূল লক্ষ্য।\n\nপরিষ্কার ও রক্ষণাবেক্ষণযোগ্য কোডের পাশাপাশি প্রতিটি ফিচারের পেছনের আসল সমস্যাটি বুঝে সমাধান করতে পছন্দ করি। ই-কমার্স, ডিজিটাল ওয়ালেট কিংবা প্রতিষ্ঠানের ওয়েবসাইট—সব ক্ষেত্রেই নিরাপত্তা, স্পষ্টতা ও ব্যবহারকারীর স্বাচ্ছন্দ্যকে গুরুত্ব দিই।",
        ];

        $settings = Setting::query()->first();

        if (! $settings) {
            $settings = Setting::query()->create($profile + $profileBn);
        } else {
            $missingProfileValues = collect($profile)
                ->filter(fn (mixed $value, string $key): bool => blank($settings->getAttribute($key))
                    || ($key === 'site_title' && in_array($settings->getAttribute($key), ['Laravel', 'My Portfolio'], true)))
                ->all();

            if ($missingProfileValues !== []) {
                $settings->update($missingProfileValues);
            }

            foreach ($profileBn as $translatedKey => $translatedValue) {
                $englishKey = substr($translatedKey, 0, -3);

                if (blank($settings->getAttribute($translatedKey))
                    && $settings->getAttribute($englishKey) === $profile[$englishKey]) {
                    $settings->setAttribute($translatedKey, $translatedValue);
                }
            }

            if ($settings->isDirty()) {
                $settings->save();
            }
        }

        foreach ([
            [
                'title' => 'Sohojkroy.com',
                'description' => 'An e-commerce platform built for seamless online shopping and digital transactions, with a streamlined checkout flow and a responsive storefront.',
                'title_bn' => 'Sohojkroy.com',
                'description_bn' => 'সহজ ও নিরাপদ অনলাইন কেনাকাটা এবং ডিজিটাল লেনদেনের জন্য তৈরি একটি ই-কমার্স প্ল্যাটফর্ম।',
                'tech_stack' => ['Laravel', 'PHP', 'JavaScript', 'MySQL'],
                'github_url' => 'https://github.com/itsjoy2',
                'live_url' => 'https://sohojkroy.com',
            ],
            [
                'title' => 'Mindchainwallet.com',
                'description' => 'A secure digital wallet and blockchain-based financial platform focused on safe transactions and transparent account management.',
                'title_bn' => 'Mindchainwallet.com',
                'description_bn' => 'নিরাপদ লেনদেন ও স্বচ্ছ অ্যাকাউন্ট ব্যবস্থাপনার জন্য তৈরি একটি সুরক্ষিত ডিজিটাল ওয়ালেট ও ব্লকচেইন প্ল্যাটফর্ম।',
                'tech_stack' => ['Laravel', 'PHP', 'JavaScript', 'Blockchain'],
                'github_url' => 'https://github.com/itsjoy2',
                'live_url' => 'https://mindchainwallet.com',
            ],
            [
                'title' => 'Mindchainecosystem.com',
                'description' => 'A comprehensive ecosystem platform that brings multiple decentralized services together under one connected, user-friendly experience.',
                'title_bn' => 'Mindchainecosystem.com',
                'description_bn' => 'বিভিন্ন বিকেন্দ্রীভূত সেবাকে একত্র করে সহজ ও সমন্বিত অভিজ্ঞতা দেওয়ার একটি পূর্ণাঙ্গ ইকোসিস্টেম প্ল্যাটফর্ম।',
                'tech_stack' => ['Laravel', 'PHP', 'JavaScript', 'Web3'],
                'github_url' => 'https://github.com/itsjoy2',
                'live_url' => 'https://mindchainecosystem.com',
            ],
            [
                'title' => 'KDBA.com.bd',
                'description' => 'An official organizational website designed for institutional management and public engagement, with clear information architecture and accessible content.',
                'title_bn' => 'KDBA.com.bd',
                'description_bn' => 'প্রাতিষ্ঠানিক ব্যবস্থাপনা ও জনসম্পৃক্ততার জন্য তৈরি একটি অফিসিয়াল ওয়েবসাইট; এতে তথ্য সহজে খুঁজে পাওয়া যায় এবং সবার জন্য ব্যবহারযোগ্য।',
                'tech_stack' => ['Laravel', 'PHP', 'JavaScript', 'HTML/CSS'],
                'github_url' => 'https://github.com/itsjoy2',
                'live_url' => 'https://kdba.com.bd',
            ],
        ] as $project) {
            $record = Project::query()->firstOrCreate(['title' => $project['title']], $project);

            foreach (['title_bn', 'description_bn'] as $translatedField) {
                $englishField = substr($translatedField, 0, -3);

                if (blank($record->getAttribute($translatedField))
                    && $record->getAttribute($englishField) === $project[$englishField]) {
                    $record->setAttribute($translatedField, $project[$translatedField]);
                }
            }

            if ($record->isDirty()) {
                $record->save();
            }
        }

        foreach ([
            ['name' => 'PHP', 'category' => 'Backend', 'description' => 'Server-side logic, secure APIs, and clean object-oriented code.', 'name_bn' => 'PHP', 'category_bn' => 'ব্যাকএন্ড', 'description_bn' => 'সার্ভার-সাইড লজিক, নিরাপদ API এবং পরিচ্ছন্ন অবজেক্ট-ওরিয়েন্টেড কোড।', 'icon' => 'braces'],
            ['name' => 'Laravel', 'category' => 'Backend', 'description' => 'Full-featured applications with Eloquent, routing, auth, and queues.', 'name_bn' => 'Laravel', 'category_bn' => 'ব্যাকএন্ড', 'description_bn' => 'Eloquent, routing, authentication ও queue-সহ পূর্ণাঙ্গ অ্যাপ্লিকেশন তৈরি।', 'icon' => 'flame'],
            ['name' => 'HTML / CSS', 'category' => 'Frontend', 'description' => 'Semantic markup and responsive layouts with modern styling.', 'name_bn' => 'HTML / CSS', 'category_bn' => 'ফ্রন্টএন্ড', 'description_bn' => 'আধুনিক স্টাইলিংসহ অর্থবহ markup ও রেসপনসিভ লেআউট তৈরি।', 'icon' => 'code-xml'],
            ['name' => 'JavaScript', 'category' => 'Frontend', 'description' => 'Interactive interfaces, smooth animations, and dynamic behavior.', 'name_bn' => 'JavaScript', 'category_bn' => 'ফ্রন্টএন্ড', 'description_bn' => 'ইন্টারঅ্যাকটিভ ইন্টারফেস, সাবলীল অ্যানিমেশন ও ডাইনামিক আচরণ তৈরি।', 'icon' => 'zap'],
            ['name' => 'MySQL', 'category' => 'Database', 'description' => 'Relational database design and efficient queries.', 'name_bn' => 'MySQL', 'category_bn' => 'ডেটাবেজ', 'description_bn' => 'রিলেশনাল ডেটাবেজ নকশা ও কার্যকর query লেখা।', 'icon' => 'database'],
            ['name' => 'RESTful APIs', 'category' => 'Backend', 'description' => 'Secure, maintainable API design and integration.', 'name_bn' => 'RESTful APIs', 'category_bn' => 'ব্যাকএন্ড', 'description_bn' => 'নিরাপদ, রক্ষণাবেক্ষণযোগ্য API নকশা ও ইন্টিগ্রেশন।', 'icon' => 'network'],
            ['name' => 'Responsive Design', 'category' => 'Frontend', 'description' => 'Interfaces that work across devices and screen sizes.', 'name_bn' => 'রেসপনসিভ ডিজাইন', 'category_bn' => 'ফ্রন্টএন্ড', 'description_bn' => 'সব ধরনের ডিভাইস ও স্ক্রিনে মানানসই ইন্টারফেস তৈরি।', 'icon' => 'smartphone'],
            ['name' => 'Problem Solving', 'category' => 'Other', 'description' => 'Turning complex ideas into straightforward experiences.', 'name_bn' => 'সমস্যা সমাধান', 'category_bn' => 'অন্যান্য', 'description_bn' => 'জটিল ধারণাকে সহজ ও কার্যকর অভিজ্ঞতায় রূপ দেওয়া।', 'icon' => 'lightbulb'],
            ['name' => 'Bootstrap', 'category' => 'Frontend', 'description' => 'Building responsive, mobile-first interfaces with Bootstrap components and utilities.', 'name_bn' => 'Bootstrap', 'category_bn' => 'ফ্রন্টএন্ড', 'description_bn' => 'Bootstrap-এর component ও utility ব্যবহার করে রেসপনসিভ, mobile-first ইন্টারফেস তৈরি।', 'icon' => 'layout-template'],
        ] as $skill) {
            $record = Skill::query()->firstOrCreate(['name' => $skill['name']], $skill);

            foreach (['name_bn', 'category_bn', 'description_bn'] as $translatedField) {
                $englishField = substr($translatedField, 0, -3);

                if (blank($record->getAttribute($translatedField))
                    && $record->getAttribute($englishField) === $skill[$englishField]) {
                    $record->setAttribute($translatedField, $skill[$translatedField]);
                }
            }

            if ($record->isDirty()) {
                $record->save();
            }
        }

        $contentCache->invalidate();
    }
}

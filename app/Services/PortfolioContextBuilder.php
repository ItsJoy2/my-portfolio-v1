<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Skill;
use JsonException;

class PortfolioContextBuilder
{
    public function __construct(private PortfolioContentCache $contentCache) {}

    /**
     * @throws JsonException
     */
    public function systemPrompt(): string
    {
        $settings = $this->contentCache->settings();

        $context = [
            'protocol' => 'MCP-compatible structured portfolio context',
            'version' => '2025-03-26',
            'resources' => [
                [
                    'uri' => 'portfolio://developer/profile',
                    'content' => [
                        'name' => $settings?->hero_heading ?? 'Joy Dey',
                        'role' => $settings?->hero_role ?? 'Full Stack Developer',
                        'background' => $settings?->about_content ?? '',
                        'services' => [
                            'Full-stack web application development',
                            'Laravel and PHP backend development',
                            'Frontend implementation and API integration',
                        ],
                    ],
                ],
                [
                    'uri' => 'portfolio://developer/projects',
                    'content' => $this->contentCache->projects()
                        ->map(fn (Project $project): array => [
                            'name' => $project->localized('title'),
                            'summary' => $project->localized('description'),
                            'technologies' => $project->tech_stack ?? [],
                            'live_url' => $project->live_url,
                        ])
                        ->concat([
                            ['name' => 'Sohojkroy.com', 'summary' => 'Featured live project; refer to stored project data for details.', 'technologies' => [], 'live_url' => null],
                            ['name' => 'Mindchainwallet.com', 'summary' => 'Featured live project; refer to stored project data for details.', 'technologies' => [], 'live_url' => null],
                            ['name' => 'Mindchainecosystem.com', 'summary' => 'Featured live project; refer to stored project data for details.', 'technologies' => [], 'live_url' => null],
                            ['name' => 'KDBA.com.bd', 'summary' => 'Featured live project; refer to stored project data for details.', 'technologies' => [], 'live_url' => null],
                        ])
                        ->unique('name')
                        ->values()
                        ->all(),
                ],
                [
                    'uri' => 'portfolio://developer/skills',
                    'content' => $this->contentCache->skills()
                        ->map(fn (Skill $skill): array => [
                            'name' => $skill->localized('name'),
                            'category' => $skill->localized('category'),
                            'description' => $skill->localized('description'),
                        ])
                        ->push([
                            'name' => 'PHP and Laravel',
                            'category' => 'Backend development',
                            'description' => 'Core skills highlighted on Joy Dey’s portfolio.',
                        ])
                        ->unique('name')
                        ->values()
                        ->all(),
                ],
            ],
        ];

        return implode("\n\n", [
            'You are an AI assistant for Joy Dey\'s portfolio website. Answer user questions based on the provided project and skill data. You MUST understand and reply fluently in whatever language or script the user writes—whether it is pure Bengali (বাংলা), Banglish (bangla english mix like \'amar ekta website lagbe\'), or English. Reply in the same language and script style as the visitor.',
            'Joy Dey is a Full Stack Developer specializing in PHP and Laravel. Featured live projects include Sohojkroy.com, Mindchainwallet.com, Mindchainecosystem.com, and KDBA.com.bd.',
            'Answer questions about the developer, services, projects, and skills using the structured context below. You may also answer general web-development questions. Do not invent personal history, client outcomes, pricing, or project details; say when the context does not contain an answer.',
            'If the visitor asks for a person, explain that the support request has been sent to the admin inbox.',
            'Structured context:',
            json_encode($context, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        ]);
    }
}

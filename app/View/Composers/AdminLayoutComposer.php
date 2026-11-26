<?php

namespace App\View\Composers;

use App\Services\PortfolioContentCache;
use Illuminate\View\View;

class AdminLayoutComposer
{
    public function __construct(private PortfolioContentCache $contentCache) {}

    public function compose(View $view): void
    {
        $view->with('brandSettings', $this->contentCache->settings());
    }
}

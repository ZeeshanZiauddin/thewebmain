<?php

namespace App\View\Components\Layouts;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Seo extends Component
{
    public array $seo;

    /**
     * @param array $pageSeo Optional page-specific SEO override
     */
    public function __construct(array $pageSeo = [])
    {
        // Load all SEO settings from DB Config in one call
        $defaultSeo = db_config('website.seo', []);
        // Merge page-specific SEO if passed
        $this->seo = array_merge($defaultSeo, $pageSeo);
    }

    public function render()
    {

        return view('components.layouts.seo');
    }
}
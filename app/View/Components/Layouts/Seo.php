<?php

namespace App\View\Components\Layouts;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Seo extends Component
{
    public array $seo;
    public array $settings;
    public array $schema;

    /**
     * @param array $pageSeo Optional page-specific SEO override
     * @param array $pageSetting Optional page-specific Settings override
     */
    public function __construct(array $pageSeo = [], array $pageSetting = [])
    {
        // Load all SEO settings from DB Config
        $defaultSeo = db_config('website.seo', []);
        $defaultSetting = db_config('website.site', []);

        // Merge page-specific overrides
        $this->seo = array_merge($defaultSeo, $pageSeo);
        $this->settings = array_merge($defaultSetting, $pageSetting);

        // Compile TravelAgency schema here
        $sameAs = [];
        if (!empty($this->settings['social']) && is_array($this->settings['social'])) {
            foreach ($this->settings['social'] as $social) {
                if (!empty($social['url'])) {
                    $sameAs[] = $social['url'];
                }
            }
        }

        $this->schema = [
            "@context" => "https://schema.org",
            "@type" => "TravelAgency",
            "name" => $this->seo['name'] ?? config('app.name'),
            "url" => url('/'),
            "logo" => $this->seo['logo'] ?? '',
            "image" => $this->seo['logo'] ?? '',
            "description" => $this->seo['description'] ?? '',
            "telephone" => $this->settings['phone'] ?? '',
            "email" => $this->settings['email'] ?? '',
            "address" => [
                "@type" => "PostalAddress",
                "streetAddress" => $this->settings['address'] ?? '',
                "addressLocality" => "London",
                "addressCountry" => "GB"
            ],
            "areaServed" => [
                "@type" => "Country",
                "name" => "United Kingdom"
            ],
            "sameAs" => $sameAs
        ];
    }

    public function render()
    {
        return view('components.layouts.seo');
    }
}
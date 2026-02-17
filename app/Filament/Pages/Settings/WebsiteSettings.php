<?php

namespace App\Filament\Pages\Settings;

use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Inerba\DbConfig\AbstractPageSettings;
use Filament\Schemas\Schema;

class WebsiteSettings extends AbstractPageSettings
{
    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    protected static ?string $title = 'Website';

    // protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-wrench-screwdriver'; // Uncomment if you want to set a custom navigation icon

    // protected ?string $subheading = ''; // Uncomment if you want to set a custom subheading

    // protected static ?string $slug = 'website-settings'; // Uncomment if you want to set a custom slug

    protected string $view = 'filament.pages.settings.website-settings';

    protected function settingName(): string
    {
        return 'website';
    }

    /**
     * Provide default values.
     *
     * @return array<string, mixed>
     */
    public function getDefaultData(): array
    {
        return [
            'seo' => [
                // 🔹 Basic SEO
                'name' => 'Website Name',
                'title' => 'Website Title',
                'description' => 'This is the default meta description for the website.',
                'keywords' => [
                    'travel',
                    'flights',
                    'booking',
                    'tourism',
                ],
                'canonical_url' => 'https://example.com',

                // 🔹 Open Graph
                'og_title' => 'Website Title',
                'og_description' => 'This is the Open Graph description for social sharing.',
                'og_image' => 'https://example.com/og-image.jpg',
                'og_type' => 'website',
                'og_site_name' => 'Website Name',

                // 🔹 Twitter
                'twitter_title' => 'Website Title',
                'twitter_description' => 'Twitter card description goes here.',
                'twitter_image' => 'https://example.com/twitter-image.jpg',
                'twitter_card' => 'summary_large_image',

                // 🔹 Robots & Indexing
                'robots' => 'index, follow',
                'sitemap_url' => 'https://example.com/sitemap.xml',

                // 🔹 Verification
                'google_verification' => '',
                'bing_verification' => '',

                // 🔹 Assets
                'favicon' => 'https://example.com/favicon.ico',
                'logo' => 'https://example.com/logo.png',
            ],

            'site' => [
                'phone' => '+44 123 456 789',
                'phone2' => '',
                'email' => 'info@example.com',
                'whatsapp' => '+44 123 456 789',
                'currency' => '£',
                'trustpiolet' => '4.6'
            ],
            'social' => [
                [

                    'type' => 'blade', // blade | svg | image
                    'icon' => 'heroicon-o-facebook', // for blade
                    'label' => 'Facebook',
                    'url' => 'https://facebook.com',

                ],
                [
                    'label' => 'Instagram',
                    'type' => 'blade', // blade | svg | image
                    'icon' => 'heroicon-o-facebook', // for blade
                    'image' => '/storage/social/facebook.png',
                    'url' => 'https://instagram.com/',
                ],
                [
                    'label' => 'Twitter / X',
                    'type' => 'blade', // blade | svg | image
                    'icon' => 'heroicon-o-facebook', // for blade
                    'image' => '/storage/social/facebook.png',
                    'url' => 'https://twitter.com/',
                ],
            ],
            'backgrounds' => [
                [
                    'key' => 'home_hero',
                    'label' => 'Home Hero',
                    'image' => null,
                ],
                [
                    'key' => 'newsletter',
                    'label' => 'Newsletter',
                    'image' => null,
                ],
                [
                    'key' => 'policies',
                    'label' => 'Policies Pages',
                    'image' => null,
                ],
                [
                    'key' => 'footer',
                    'label' => 'Footer',
                    'image' => null,
                ],
            ],


        ];
    }


    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Tabs::make('Website Settings')
                    ->tabs([

                        // 🔍 BASIC SEO
                        Tab::make('Basic SEO')
                            ->schema([
                                TextInput::make('seo.name')
                                    ->label('Website Name'),

                                TextInput::make('seo.title')
                                    ->label('Meta Title')
                                    ->helperText('Default title used across the website'),

                                Textarea::make('seo.description')
                                    ->label('Meta Description')
                                    ->rows(2)
                                    ->columnSpanFull(),

                                TagsInput::make('seo.keywords')
                                    ->label('Meta Keywords')
                                    ->columnSpanFull(),

                                TextInput::make('seo.canonical_url')
                                    ->label('Canonical URL')
                                    ->placeholder('https://example.com'),
                            ])
                            ->columns(2),

                        // 🌐 OPEN GRAPH
                        Tab::make('Open Graph')
                            ->schema([
                                TextInput::make('seo.og_title')
                                    ->label('OG Title'),



                                TextInput::make('seo.og_image')
                                    ->label('OG Image URL'),

                                TextInput::make('seo.og_type')
                                    ->label('OG Type')
                                    ->default('website'),

                                TextInput::make('seo.og_site_name')
                                    ->label('OG Site Name'),
                                Textarea::make('seo.og_description')
                                    ->label('OG Description')
                                    ->rows(2)
                                    ->columnSpanFull(),
                            ])
                            ->columns(2),

                        // 🐦 TWITTER
                        Tab::make('Twitter')
                            ->schema([
                                TextInput::make('seo.twitter_title')
                                    ->label('Twitter Title'),



                                TextInput::make('seo.twitter_image')
                                    ->label('Twitter Image URL'),

                                TextInput::make('seo.twitter_card')
                                    ->label('Twitter Card Type')
                                    ->default('summary_large_image'),
                                Textarea::make('seo.twitter_description')
                                    ->label('Twitter Description')
                                    ->rows(2)
                                    ->columnSpanFull(),
                            ])
                            ->columns(2),

                        // 🤖 INDEXING & VERIFICATION
                        Tab::make('Indexing & Verification')
                            ->schema([
                                TextInput::make('seo.robots')
                                    ->label('Robots Meta')
                                    ->default('index, follow'),

                                TextInput::make('seo.sitemap_url')
                                    ->label('Sitemap URL')
                                    ->placeholder('https://example.com/sitemap.xml'),

                                TextInput::make('seo.google_verification')
                                    ->label('Google Site Verification'),

                                TextInput::make('seo.bing_verification')
                                    ->label('Bing Site Verification'),

                                TextInput::make('seo.favicon')
                                    ->label('Favicon URL'),

                                TextInput::make('seo.logo')
                                    ->label('Website Logo URL'),
                            ])
                            ->columns(2),

                        // 📞 CONTACT
                        Tab::make('Contact / Site Info')
                            ->schema([
                                TextInput::make('site.phone')->label('Phone'),
                                TextInput::make('site.currency')->label('Currency'),
                                TextInput::make('site.phone2')->label('Alternate Phone'),
                                TextInput::make('site.email')->label('Email'),
                                TextInput::make('site.whatsapp')->label('WhatsApp'),
                                TextInput::make('site.trustpiolet')->label('Trust Piolet'),
                                Textarea::make('site.address')->label('address'),
                            ])
                            ->columns(2),
                        // 🌍 SOCIAL LINKS
                        Tab::make('Social')
                            ->schema([
                                Repeater::make('social')
                                    ->label('Social Links')
                                    ->schema([

                                        // 🔹 Label
                                        TextInput::make('label')
                                            ->label('Label')
                                            ->required(),

                                        // 🔹 URL
                                        TextInput::make('url')
                                            ->label('Profile URL')
                                            ->url()
                                            ->required(),
                                        // 🔹 Icon Type
                                        Select::make('type')
                                            ->label('Icon Type')
                                            ->options([
                                                'blade' => 'Blade Icon (Heroicons)',
                                                'svg' => 'Custom SVG',
                                                'image' => 'Image',
                                            ])
                                            ->required()
                                            ->default('blade')
                                            ->reactive(),

                                        // 🔹 Blade Icon Selector
                                        TextInput::make('icon')->placeholder('<heroicon-o-facebook/>'),
                                        // 🔹 SVG Input
                                        Textarea::make('svg')
                                            ->label('SVG Markup')
                                            ->rows(4)
                                            ->placeholder('<svg>...</svg>')
                                            ->visible(fn($get) => $get('type') === 'svg')
                                            ->required(fn($get) => $get('type') === 'svg'),

                                        // 🔹 Image Upload
                                        FileUpload::make('image')
                                            ->label('Icon Image')
                                            ->image()
                                            ->directory('social-icons')
                                            ->visible(fn($get) => $get('type') === 'image')
                                            ->required(fn($get) => $get('type') === 'image'),

                                    ])
                                    ->columns(4)
                                    ->reorderable()
                                    ->collapsed()
                                    ->itemLabel(fn(array $state) => $state['label'] ?? 'Social link')
                                    ->addActionLabel('Add Social Link'),
                            ])
                            ->columnSpanFull(),
                        Tab::make('Background Images')
                            ->schema([

                                FileUpload::make('image')
                                    ->label('Background Image')
                                    ->image()
                                    ->imageEditor()
                                    ->optimize('webp')
                                    ->maxImageWidth(1920)
                                    ->maxImageHeight(1080)
                                    ->directory('pages/backgrounds')
                                    ->disk('public')
                                    ->visibility('public')
                                    ->required()
                                    ->multiple()
                                    ->columnSpanFull(),
                            ])

                    ])
                    ->columnSpanFull(),
            ])
            ->statePath('data');
    }


}
<?php

namespace App\Filament\Pages\Settings;

use BackedEnum;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Tabs;
use Inerba\DbConfig\AbstractPageSettings;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;

class UmrahSettings extends AbstractPageSettings
{
    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    protected static ?string $title = 'Umrah Settings';

    protected string $view = 'filament.pages.settings-umrah-settings';

    protected function settingName(): string
    {
        return 'settings-umrah';
    }

    /**
     * Default values
     */
    public function getDefaultData(): array
    {
        return [
            'contact_phone' => '+92 300 1234567',
            'contact_whatsapp' => '+92 300 1234567',
            'contact_email' => 'info@example.com',
            'seo_title' => 'Best Umrah Packages',
            'seo_description' => 'Explore the best Umrah packages and travel services.',
            'seo_keywords' => 'umrah, umrah packages, umrah travel, umrah services',
            'seo_og_image' => '', // You can set a default image path here if needed
            'umrah_bg_images' => [], // Add default image paths if needed
        ];
    }

    public function form(Schema $schema): Schema
    {
        $defaults = $this->getDefaultData();

        return $schema
            ->components([
                Tabs::make('Umrah Settings Tabs')
                    ->tabs([
                        Tabs\Tab::make('Contact Details')
                            ->schema([
                                TextInput::make('contact_phone')
                                    ->label('Phone')
                                    ->default($defaults['contact_phone'])
                                    ->placeholder('+92 300 1234567'),

                                TextInput::make('contact_whatsapp')
                                    ->label('WhatsApp')
                                    ->default($defaults['contact_whatsapp'])
                                    ->placeholder('+92 300 1234567'),

                                TextInput::make('contact_email')
                                    ->label('Email')
                                    ->default($defaults['contact_email'])
                                    ->placeholder('info@example.com'),
                            ]),

                        Tabs\Tab::make('SEO Details')
                            ->schema([
                                TextInput::make('seo.title')
                                    ->label('SEO Title')
                                    ->default($defaults['seo_title']),

                                Textarea::make('seo.description')
                                    ->label('SEO Description')
                                    ->default($defaults['seo_description']),

                                TextInput::make('seo.keywords')
                                    ->label('SEO Keywords')
                                    ->default($defaults['seo_keywords'])
                                    ->placeholder('umrah, umrah packages, travel'),

                                FileUpload::make('seo.og_image')
                                    ->label('SEO OG Image')
                                    ->directory('seo')
                                    ->image()
                                    ->default($defaults['seo_og_image']),
                            ]),

                        Tabs\Tab::make('Umrah Background Images')
                            ->schema([
                                FileUpload::make('umrah_bg_images')
                                    ->label('Umrah Background Image')
                                    ->image()
                                    ->imageEditor()
                                    ->optimize('webp')
                                    ->maxImageWidth(720)
                                    ->directory('pages/backgrounds/umrah')
                                    ->disk('public')
                                    ->visibility('public')
                                    ->required()
                                    ->multiple()
                                    ->columnSpanFull(),
                            ]),
                    ])
            ])
            ->statePath('data');
    }
}
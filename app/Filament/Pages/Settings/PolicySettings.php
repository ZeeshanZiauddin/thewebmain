<?php

namespace App\Filament\Pages\Settings;

use BackedEnum;
use Filament\Schemas\Components\Section;
use Inerba\DbConfig\AbstractPageSettings;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components;
use Filament\Schemas\Schema;

class PolicySettings extends AbstractPageSettings
{
    /**
     * @var array<string, mixed> | null
     */
    public ?array $data = [];

    protected static ?string $title = 'Policy';

    protected string $view = 'filament.pages.settings.policy-settings';

    protected function settingName(): string
    {
        return 'policy';
    }

    /**
     * Provide default values.
     *
     * @return array<string, mixed>
     */
    public function getDefaultData(): array
    {
        return [
            'policies' => [
                [
                    'title' => 'Privacy Policy',
                    'slug' => 'privacy-policy',
                    'content' => 'Default privacy policy content here.',
                ],
                [
                    'title' => 'Terms & Conditions',
                    'slug' => 'terms-conditions',
                    'content' => 'Default terms & conditions content here.',
                ],
            ],
        ];
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()->schema([
                    Repeater::make('policies')
                        ->label('Policies')
                        ->schema([
                            TextInput::make('title')
                                ->label('Title')
                                ->required(),

                            TextInput::make('slug')
                                ->label('Slug')
                                ->required()
                                ->helperText('Used in URLs, e.g., /policies/privacy-policy'),

                            Textarea::make('content')
                                ->label('Content')
                                ->rows(6)
                                ->required(),
                        ])
                        ->columns(1)
                        ->reorderable()
                        ->collapsed()
                        ->itemLabel(fn(array $state) => $state['title'] ?? 'Policy')
                        ->addActionLabel('Add Policy'),
                ])


            ])
            ->statePath('data');
    }
}
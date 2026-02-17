<?php

namespace App\Filament\Resources\Policies\Schemas;

use App\Models\Policy;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;

class PolicyForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Wizard::make([
                    // Step 1: Basic Info
                    Step::make('Basic Info')
                        ->schema([
                            TextInput::make('title')
                                ->label('Title')
                                ->required()
                            ,

                            TextInput::make('slug')
                                ->label('Slug')
                                ->required()
                                ->unique('policies', 'slug', ignoreRecord: true)
                                ->helperText('Used in URLs, e.g., /policies/privacy-policy'),
                        ]),

                    // Step 2: SEO
                    Step::make('SEO')
                        ->schema([
                            TextInput::make('meta_title')
                                ->label('Meta Title')
                                ->maxLength(70),

                            Textarea::make('meta_keywords')
                                ->label('Meta Keywords')
                                ->helperText('Press enter to add keywords'),

                            Textarea::make('meta_description')
                                ->label('Meta Description')
                                ->rows(3)
                                ->maxLength(160),
                        ]),

                    // Step 3: Content
                    Step::make('Content')
                        ->schema([
                            RichEditor::make('content')
                                ->label('Content')
                                ->json()
                                ->required(),
                        ]),
                ])
                    ->columnSpanFull(),
            ]);
    }
}
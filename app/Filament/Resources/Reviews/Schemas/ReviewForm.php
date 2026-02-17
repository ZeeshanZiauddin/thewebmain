<?php

namespace App\Filament\Resources\Reviews\Schemas;

use App\Enums\ReviewPlatform;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ReviewForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('customer_name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('agent_name')
                    ->maxLength(255),

                TextInput::make('destination')
                    ->maxLength(255),

                Textarea::make('message')
                    ->required()
                    ->rows(5)
                    ->columnSpanFull(),
                Select::make('platform')

                    ->options(ReviewPlatform::class)
                    ->placeholder('Select platform')
                    ->required(),

                Toggle::make('is_active')
                    ->label('Active')
                    ->default(true),
            ]);
    }
}
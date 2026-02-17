<?php

namespace App\Filament\Resources\Newsletters\Schemas;

use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class NewsletterForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true),

                KeyValue::make('fields')
                    ->label('Extra Fields (JSON)')
                    ->helperText('Store additional subscriber info as JSON. Example: {"name":"John"}'),
            ]);
    }
}
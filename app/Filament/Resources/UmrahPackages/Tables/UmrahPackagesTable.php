<?php

namespace App\Filament\Resources\UmrahPackages\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class UmrahPackagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('short_title')->searchable()->sortable(),
                TextColumn::make('price')->money('GBP', true)->sortable(),
                TextColumn::make('discount')->label('Discount %')->sortable(),
                IconColumn::make('is_featured')->boolean(),
                TextColumn::make('from_date')->date(),
                TextColumn::make('to_date')->date(),
            ])
            ->filters([
                TernaryFilter::make('is_featured')->label('Featured'),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
<?php

namespace App\Filament\Resources\UmrahPackages\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class UmrahPackageForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                Wizard::make([
                    Step::make('Basic Info')
                        ->icon('heroicon-o-information-circle')
                        ->schema([
                            TextInput::make('short_title')->required()->maxLength(255)->afterStateUpdated(function ($state, $set) {
                                $slug = Str::slug($state);
                                $set('slug', $slug);
                            })->live(true),
                            TextInput::make('long_title'),
                            TextInput::make('slug')->readOnly()->live(),
                            TextInput::make('star')->numeric()->maxLength(5)->minLength(1),
                            FileUpload::make('images')
                                ->disk('public')
                                ->directory('umrah_packages')
                                ->multiple()
                                ->image()
                                ->optimize('webp')
                                ->maxImageWidth(1024)
                                ->imageEditor()
                                ->imageEditorAspectRatios([
                                    '16:9',
                                    '21:9',
                                ])
                                ->reorderable()
                                ->visibility('public')
                                ->maxFiles(10),
                            Select::make('airline_id')
                                ->relationship('airline', 'name'),

                        ]),
                    Step::make('Details')
                        ->icon('heroicon-o-information-circle')
                        ->schema([

                            RichEditor::make('description')->extraAttributes(['style' => 'min-height: 300px;']),
                            Textarea::make('short_description')
                                ->rows(3)
                                ->placeholder('Add Short Description For Cards...'),
                        ]),

                    Step::make('Stay Details')
                        ->icon('heroicon-o-building-office')
                        ->schema([
                            Fieldset::make('Makkah Stay')
                                ->schema([
                                    TextInput::make('makkah.days')->numeric()->label('Days in Makkah'),
                                    TextInput::make('makkah.hotel')->label('Hotel Name'),
                                ]),
                            Fieldset::make('Madinah Stay')
                                ->schema([
                                    TextInput::make('madinah.days')->numeric()->label('Days in Madinah'),
                                    TextInput::make('madinah.hotel')->label('Hotel Name'),
                                ]),
                        ]),

                    Step::make('Pricing & Highlights')
                        ->icon('heroicon-o-currency-dollar')
                        ->schema([
                            TextInput::make('price')->numeric()->prefix('£')->required(),
                            TextInput::make('discount')->numeric()->suffix('%')->maxValue(100),
                            Repeater::make('key_points')
                                ->schema([
                                    TextInput::make('point')->label('Key Point'),
                                ])
                                ->columns(1)
                                ->defaultItems(1)
                                ->label('Key Points'),
                            Toggle::make('is_featured')->label('Featured Package')->default(false),
                        ]),

                    Step::make('Schedule & Assign')
                        ->icon('heroicon-o-calendar')
                        ->schema([
                            DatePicker::make('from_date')->label('From Date'),
                            DatePicker::make('to_date')->label('To Date'),
                            Select::make('user_id')
                                ->relationship('user', 'name')
                                ->default(fn() => Auth::id()),
                        ]),
                ])->submitAction('Save Package')->columnSpanFull(),
            ]);
    }
}
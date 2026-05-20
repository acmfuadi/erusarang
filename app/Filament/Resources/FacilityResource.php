<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FacilityResource\Pages;
use App\Models\Facility;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
// Import komponen yang dibutuhkan
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;

class FacilityResource extends Resource
{
    protected static ?string $model = Facility::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';
    protected static ?string $navigationGroup = 'Profil';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Bagian Informasi Utama
                Section::make('Detail Fasilitas')
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255),
                        Textarea::make('description')
                            ->required()
                            ->rows(5),
                        FileUpload::make('image')
                            ->label('Foto Utama (Cover)')
                            ->image()
                            ->directory('facilities')
                            ->required(),
                    ]),

                // Bagian Galeri Slider (Repeater)
                Section::make('Galeri Foto Slider')
                    ->description('Tambahkan foto-foto tambahan untuk slider di halaman depan')
                    ->schema([
                        Repeater::make('galleries')
                            ->relationship('galleries') // Ini nyambung ke relasi di Model
                            ->schema([
                                FileUpload::make('image')
                                    ->label('Foto Slider')
                                    ->image()
                                    ->directory('facilities/galleries')
                                    ->required(),
                            ])
                            ->grid(2)
                            ->label('Koleksi Foto Tambahan')
                            ->collapsible()
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image'),
                Tables\Columns\TextColumn::make('title')->searchable(),
                Tables\Columns\TextColumn::make('description')->limit(50),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFacilities::route('/'),
            'create' => Pages\CreateFacility::route('/create'),
            'edit' => Pages\EditFacility::route('/{record}/edit'),
        ];
    }
}
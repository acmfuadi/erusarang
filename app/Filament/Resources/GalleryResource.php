<?php

namespace App\Filament\Resources;

use App\Filament\Resources\GalleryResource\Pages;
use App\Models\Gallery;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GalleryResource extends Resource
{
    protected static ?string $model = Gallery::class;
    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationLabel = 'Galeri Multimedia';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Konten Galeri')
                    ->schema([
                        Forms\Components\TextInput::make('caption')
                            ->label('Keterangan')
                            ->required(),

                        Forms\Components\Select::make('type')
                            ->label('Tipe Media')
                            ->options(['foto' => 'Foto', 'video' => 'Video'])
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($set) {
                                // Bersihkan field setiap kali ganti tipe agar tidak bentrok
                                $set('foto_path', null);
                                $set('video_path', null);
                            }),

                        // Field khusus Foto
                        Forms\Components\FileUpload::make('foto_path')
                            ->label('Unggah Foto')
                            ->image()
                            ->directory('gallery')
                            ->visible(fn ($get) => $get('type') === 'foto')
                            ->required(fn ($get) => $get('type') === 'foto'),

                        // Field khusus Video
                        Forms\Components\TextInput::make('video_path')
                            ->label('URL Video YouTube')
                            ->url()
                            ->visible(fn ($get) => $get('type') === 'video')
                            ->required(fn ($get) => $get('type') === 'video'),

                        Forms\Components\TextInput::make('order')->numeric()->default(0),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order')->sortable(),
                Tables\Columns\ImageColumn::make('path')
                    ->label('Preview')
                    ->circular()
                    ->disk('public')
                    ->state(fn (Gallery $record) => $record->type === 'foto' ? $record->path : null),
                Tables\Columns\TextColumn::make('caption')->searchable(),
                Tables\Columns\BadgeColumn::make('type')
                    ->colors(['success' => 'foto', 'warning' => 'video']),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListGalleries::route('/'),
            'create' => Pages\CreateGallery::route('/create'),
            'edit' => Pages\EditGallery::route('/{record}/edit'),
        ];
    }
}
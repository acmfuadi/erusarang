<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SliderResource\Pages;
use App\Models\Slider;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SliderResource extends Resource
{
    protected static ?string $model = Slider::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form->schema([
            // Upload Gambar
            Forms\Components\FileUpload::make('image')
                ->image()
                ->directory('sliders')
                ->required()
                ->columnSpanFull(),

            // SEKSI JUDUL (Ditambahkan opsi yang lebih kecil untuk tampilan Badge/Label)
            Forms\Components\Section::make('Judul Utama')
                ->schema([
                    Forms\Components\TextInput::make('title')
                        ->label('Teks Judul')
                        ->required(),
                    Forms\Components\Select::make('title_font_size')
                        ->label('Ukuran Judul')
                        ->options([
                            'text-[10px]' => 'Sangat Kecil',
                            'text-xs'     => 'Kecil',
                            'text-sm'     => 'Normal',
                            'text-base'   => 'Besar',
                            'text-lg'     => 'Sangat Besar',
                            'text-xl'     => 'Ekstra Besar',
                        ])->default('text-sm'),
                ])->columns(2),

            // SEKSI SUBJUDUL (Ditambahkan opsi Raksasa agar lebih dominan)
            Forms\Components\Section::make('Subjudul')
                ->schema([
                    Forms\Components\Textarea::make('subtitle')
                        ->label('Teks Subjudul')
                        ->rows(3),
                    Forms\Components\Select::make('subtitle_font_size')
                        ->label('Ukuran Subjudul')
                        ->options([
                            'text-2xl' => 'Kecil',
                            'text-4xl' => 'Normal',
                            'text-6xl' => 'Besar',
                            'text-7xl' => 'Sangat Besar',
                            'text-8xl' => 'Ekstra Besar',
                            'text-9xl' => 'Raksasa',
                        ])->default('text-6xl'),
                ])->columns(2),

            // SEKSI DESKRIPSI & URUTAN
            Forms\Components\Section::make('Konten Tambahan')
                ->schema([
                    Forms\Components\Textarea::make('description')
                        ->label('Kalimat Deskripsi')
                        ->rows(3),
                    
                    Forms\Components\Group::make([
                        Forms\Components\Select::make('desc_font_size')
                            ->label('Ukuran Deskripsi')
                            ->options([
                                'text-xs'   => 'Sangat Kecil',
                                'text-sm'   => 'Kecil',
                                'text-base' => 'Normal',
                                'text-lg'   => 'Besar',
                            ])->default('text-sm'),

                        Forms\Components\TextInput::make('order')
                            ->label('Urutan Tampil')
                            ->numeric()
                            ->default(0),
                    ]),
                ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Foto'),
                Tables\Columns\TextColumn::make('title')
                    ->label('Judul')
                    ->searchable(),
                Tables\Columns\TextColumn::make('order')
                    ->label('Urutan')
                    ->sortable(),
            ])
            ->defaultSort('order', 'asc')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSliders::route('/'),
            'create' => Pages\CreateSlider::route('/create'),
            'edit' => Pages\EditSlider::route('/{record}/edit'),
        ];
    }
}
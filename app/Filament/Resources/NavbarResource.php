<?php

namespace App\Filament\Resources;

use App\Filament\Resources\NavbarResource\Pages;
use App\Models\Navbar;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class NavbarResource extends Resource
{
    protected static ?string $model = Navbar::class;

    // Mengganti icon sidebar agar lebih keren
    protected static ?string $navigationIcon = 'heroicon-o-queue-list';
    
    // Memberi nama grup di sidebar admin
    protected static ?string $navigationGroup = 'Site Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Konfigurasi Menu')
                    ->description('Atur label menu dan ke mana arah tujuannya.')
                    ->schema([
                        Forms\Components\TextInput::make('label')
                            ->label('Nama Menu')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: PROFIL atau BERITA'),

                        Forms\Components\Select::make('parent_id')
                            ->label('Induk Menu (Parent)')
                            ->placeholder('Jadikan Menu Utama')
                            ->options(Navbar::whereNull('parent_id')->pluck('label', 'id'))
                            ->searchable()
                            ->helperText('Pilih induk jika ini adalah submenu.'),

                        Forms\Components\TextInput::make('url')
                            ->label('Link / URL')
                            ->required()
                            ->placeholder('Contoh: /news, /profil/sejarah, atau #')
                            ->helperText('Gunakan # jika menu ini hanya berfungsi sebagai dropdown tanpa link.'),

                        Forms\Components\TextInput::make('sort_order')
                            ->label('Urutan')
                            ->numeric()
                            ->default(0),

                        Forms\Components\Toggle::make('is_active')
                            ->label('Status Aktif')
                            ->default(true),
                    ])->columns(2)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('label')
                    ->label('Nama Menu')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('parent.label')
                    ->label('Induk Menu')
                    ->badge()
                    ->color('info')
                    ->placeholder('Menu Utama'),

                Tables\Columns\TextColumn::make('url')
                    ->label('Link')
                    ->icon('heroicon-m-link'),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),
            ])
            // Fitur Drag & Drop untuk urutan menu
            ->reorderable('sort_order')
            ->defaultSort('sort_order', 'asc')
            ->filters([])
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
            'index' => Pages\ListNavbars::route('/'),
            'create' => Pages\CreateNavbar::route('/create'),
            'edit' => Pages\EditNavbar::route('/{record}/edit'),
        ];
    }
}
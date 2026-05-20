<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;
use Illuminate\Support\Str;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    // Ganti ikon agar lebih sesuai (Ikon keranjang belanja)
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    
    // Masukkan ke grup Navigasi yang sama dengan profil rutan lu
    protected static ?string $navigationGroup = 'Pembinaan';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(3)
                    ->schema([
                        // BAGIAN KIRI (DATA TEXT)
                        Section::make('Informasi Produk')
                            ->columnSpan(2)
                            ->schema([
                                Forms\Components\TextInput::make('name')
                                    ->label('Nama Produk')
                                    ->required()
                                    ->maxLength(255)
                                    ->placeholder('Contoh: Kerajinan Kursi Kayu Premium')
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Forms\Set $set, ?string $state) => $set('slug', Str::slug($state))),
                                
                                Forms\Components\TextInput::make('slug')
                                    ->label('Slug (URL)')
                                    ->required()
                                    ->unique(Product::class, 'slug', ignoreRecord: true)
                                    ->readonly()
                                    ->helperText('Otomatis terisi berdasarkan nama produk.'),

                                Forms\Components\TextInput::make('category')
                                    ->label('Kategori')
                                    ->placeholder('Contoh: Workshop Kemandirian')
                                    ->required(),

                                Forms\Components\Textarea::make('description')
                                    ->label('Deskripsi Singkat')
                                    ->rows(5)
                                    ->placeholder('Jelaskan detail produk di sini...'),
                            ]),

                        // BAGIAN KANAN (MEDIA & STATUS)
                        Section::make('Media & Publikasi')
                            ->columnSpan(1)
                            ->schema([
                                Forms\Components\FileUpload::make('image')
                                    ->label('Foto Produk')
                                    ->image()
                                    ->directory('products')
                                    ->disk('public')
                                    ->required()
                                    ->imageEditor(), // Memungkinkan admin crop gambar biar presisi kotak

                                Forms\Components\Toggle::make('is_active')
                                    ->label('Status Aktif')
                                    ->helperText('Matikan jika produk ingin disembunyikan dari website.')
                                    ->default(true),
                            ]),
                    ])
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                    ->label('Foto')
                    ->disk('public')
                    ->square(),

                Tables\Columns\TextColumn::make('name')
                    ->label('Nama Produk')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->color('warning'),

                Tables\Columns\IconColumn::make('is_active')
                    ->label('Status')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat Pada')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
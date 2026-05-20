<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OfficialResource\Pages;
use App\Models\Official;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OfficialResource extends Resource
{
    protected static ?string $model = Official::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    protected static ?string $navigationGroup = 'Site Management';
    protected static ?string $navigationLabel = 'Data Pejabat';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Grid::make(3)
                    ->schema([
                        Forms\Components\Group::make()
                            ->schema([
                                Forms\Components\Section::make('Identitas Utama')
                                    ->schema([
                                        Forms\Components\TextInput::make('nama')->required(),
                                        Forms\Components\TextInput::make('nip')->unique(ignoreRecord: true),
                                        Forms\Components\TextInput::make('jabatan')->required(),
                                        
                                        // TAMBAHKAN INI: Dropdown Kategori
                                        Forms\Components\Select::make('kategori')
                                            ->options([
                                                'STRUKTURAL' => 'STRUKTURAL',
                                                'FUNGSIONAL' => 'FUNGSIONAL',
                                                'PELAKSANA' => 'PELAKSANA',
                                            ])
                                            ->native(false) // Biar tampilannya modern khas Filament
                                            ->required()
                                            ->default('STRUKTURAL'),
                                    ]),

                                Forms\Components\Section::make('Media')
                                    ->schema([
                                        Forms\Components\FileUpload::make('foto')
                                            ->label('Foto Resmi')
                                            ->image()
                                            ->required()
                                            ->directory('officials')
                                            ->imageEditor()
                                            ->imageEditorAspectRatios([
                                                '3:4',
                                            ]),
                                    ]),
                            ])->columnSpan(1),

                        Forms\Components\Group::make()
                            ->schema([
                                Forms\Components\Section::make('Profil & Konten')
                                    ->schema([
                                        Forms\Components\RichEditor::make('biografi')
                                            ->toolbarButtons(['bold', 'italic', 'bulletList', 'orderedList', 'undo', 'redo'])
                                            ->columnSpanFull(),

                                        Forms\Components\Grid::make(2)
                                            ->schema([
                                                Forms\Components\TextInput::make('sort_order')->numeric()->default(0),
                                                Forms\Components\Toggle::make('is_active')->default(true)->inline(false),
                                            ]),
                                    ]),
                            ])->columnSpan(2),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('foto')->circular(),
                Tables\Columns\TextColumn::make('nama')
                    ->description(fn (Official $record): string => "NIP. " . ($record->nip ?? '-'))
                    ->searchable(),
                
                // TAMBAHKAN INI: Kolom Kategori dengan Badge warna-warni
                Tables\Columns\TextColumn::make('kategori')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'STRUKTURAL' => 'warning',
                        'FUNGSIONAL' => 'success',
                        'PELAKSANA' => 'info',
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('jabatan')->searchable(),
                Tables\Columns\IconColumn::make('is_active')->boolean(),
                Tables\Columns\TextColumn::make('sort_order')->badge(),
            ])
            ->reorderable('sort_order')
            ->defaultSort('sort_order', 'asc')
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOfficials::route('/'),
            'create' => Pages\CreateOfficial::route('/create'),
            'edit' => Pages\EditOfficial::route('/{record}/edit'),
        ];
    }
}
<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LegalConsultationResource\Pages;
use App\Models\LegalConsultation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\SelectColumn;

class LegalConsultationResource extends Resource
{
    protected static ?string $model = LegalConsultation::class;

    protected static ?string $navigationIcon = 'heroicon-o-scale'; // Ikon Timbangan
    protected static ?string $navigationGroup = 'Layanan Publik';
    protected static ?string $label = 'Konsultasi Hukum';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Pemohon')
                    ->description('Data yang diajukan oleh masyarakat melalui website.')
                    ->schema([
                        Forms\Components\TextInput::make('name_initials')
                            ->label('Inisial Nama')
                            ->disabled(),
                        Forms\Components\TextInput::make('category')
                            ->label('Kategori Perkara')
                            ->disabled(),
                        Forms\Components\Textarea::make('problem_description')
                            ->label('Uraian Masalah')
                            ->columnSpanFull()
                            ->disabled(),
                    ])->columns(2),

                Forms\Components\Section::make('Tanggapan Internal')
                    ->description('Berikan jawaban edukatif untuk pemohon.')
                    ->schema([
                        Forms\Components\Textarea::make('legal_response')
                            ->label('Tanggapan Subseksi Bantuan Hukum')
                            ->placeholder('Tuliskan jawaban hukum di sini...')
                            ->rows(5)
                            ->columnSpanFull(),
                        Forms\Components\Select::make('status')
                            ->options([
                                'Pending' => 'Pending',
                                'Dijawab' => 'Dijawab',
                                'Ditolak' => 'Ditolak',
                            ])
                            ->required()
                            ->native(false),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')
                    ->label('Tanggal Masuk')
                    ->dateTime('d M Y')
                    ->sortable(),
                TextColumn::make('name_initials')
                    ->label('Pemohon')
                    ->searchable(),
                TextColumn::make('category')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Pidana' => 'danger',
                        'Perdata' => 'success',
                        'Tata Usaha Negara' => 'info',
                        default => 'gray',
                    }),
                TextColumn::make('status')
                    ->label('Status Perkara')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Dijawab' => 'info', // Biru sesuai desain UI
                        'Pending' => 'warning', // Kuning sesuai desain UI
                        'Ditolak' => 'danger', // Merah
                        default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'Pending' => 'Pending',
                        'Dijawab' => 'Dijawab',
                        'Ditolak' => 'Ditolak',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Jawab')
                    ->icon('heroicon-m-chat-bubble-left-right'),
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
            'index' => Pages\ListLegalConsultations::route('/'),
            'create' => Pages\CreateLegalConsultation::route('/create'),
            'edit' => Pages\EditLegalConsultation::route('/{record}/edit'),
        ];
    }
}
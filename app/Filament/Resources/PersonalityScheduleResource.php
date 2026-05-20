<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PersonalityScheduleResource\Pages;
use App\Models\PersonalitySchedule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PersonalityScheduleResource extends Resource
{
    protected static ?string $model = PersonalitySchedule::class;

    // Mengganti icon agar lebih relevan dengan jadwal
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    
    // Memberikan label navigasi bahasa Indonesia
    protected static ?string $navigationLabel = 'Jadwal Kepribadian';
    protected static ?string $modelLabel = 'Jadwal Kepribadian';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Detail Jadwal')
                    ->description('Atur jadwal kegiatan pembinaan kepribadian di sini.')
                    ->schema([
                        Forms\Components\TextInput::make('day')
                            ->label('Hari')
                            ->required()
                            ->placeholder('Contoh: SENIN'),

                        Forms\Components\Textarea::make('agenda')
                            ->label('Agenda Kegiatan')
                            ->required()
                            ->rows(5)
                            ->placeholder('Gunakan baris baru untuk setiap kegiatan'),

                        Forms\Components\Toggle::make('is_highlighted')
                            ->label('Highlight Agenda')
                            ->helperText('Jika diaktifkan, teks agenda akan berwarna khusus (seperti Penyuluhan Agama).')
                            ->default(false),

                        Forms\Components\TextInput::make('sort_order')
                            ->label('Urutan Tampilan')
                            ->numeric()
                            ->default(0)
                            ->helperText('Gunakan angka untuk mengurutkan (contoh: 1 untuk Senin, 2 untuk Selasa)'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('Urutan')
                    ->sortable(),

                Tables\Columns\TextColumn::make('day')
                    ->label('Hari')
                    ->searchable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('agenda')
                    ->label('Agenda')
                    ->limit(50)
                    ->wrap(),

                Tables\Columns\IconColumn::make('is_highlighted')
                    ->label('Highlight')
                    ->boolean(),
            ])
            ->defaultSort('sort_order', 'asc') // Otomatis mengurutkan berdasarkan sort_order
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
            'index' => Pages\ListPersonalitySchedules::route('/'),
            'create' => Pages\CreatePersonalitySchedule::route('/create'),
            'edit' => Pages\EditPersonalitySchedule::route('/{record}/edit'),
        ];
    }
}
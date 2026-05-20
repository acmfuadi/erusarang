<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IntegrasiResource\Pages;
use App\Models\Integrasi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class IntegrasiResource extends Resource
{
    protected static ?string $model = Integrasi::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-check';
    protected static ?string $navigationLabel = 'Data Integrasi';
    protected static ?string $navigationGroup = 'Layanan Integrasi';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Dasar Tahanan')
                ->schema([
                    Forms\Components\TextInput::make('no_registrasi')
                        ->label('Nomor Registrasi')
                        ->required()
                        ->maxLength(50),
                    Forms\Components\TextInput::make('nama')
                        ->label('Nama Tahanan')
                        ->required()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('jenis_perkara')
                        ->label('Jenis Perkara')
                        ->required(),
                ])->columns(3),

            Forms\Components\Section::make('Proses & Jadwal Integrasi')
                ->schema([
                    Forms\Components\DatePicker::make('tgl_pengajuan_bapas')
                        ->label('Pengajuan ke Bapas'),
                    Forms\Components\DatePicker::make('tgl_litmas')
                        ->label('Pelaksanaan Litmas'),
                    Forms\Components\DatePicker::make('tgl_penerimaan_litmas')
                        ->label('Penerimaan Litmas'),
                    Forms\Components\DatePicker::make('tgl_sidang_tpp')
                        ->label('Sidang TPP'),
                    Forms\Components\DatePicker::make('tgl_unggah_ditjenpas')
                        ->label('Unggah Berkas Ditjenpas'),
                    Forms\Components\DatePicker::make('tgl_pelaksanaan_cb_pb')
                        ->label('Pelaksanaan CB/PB'),
                ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('no_registrasi')
                    ->label('No. Reg')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nama')
                    ->label('Nama Tahanan')
                    ->searchable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('jenis_perkara')
                    ->label('Perkara')
                    ->searchable(),
                Tables\Columns\TextColumn::make('tgl_sidang_tpp')
                    ->label('Sidang TPP')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('tgl_pelaksanaan_cb_pb')
                    ->label('CB/PB')
                    ->date('d M Y')
                    ->sortable()
                    ->badge()
                    ->color('success'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('jenis_perkara')
                    ->options([
                        'Narkotika' => 'Narkotika',
                        'Pencurian' => 'Pencurian',
                        'Penggelapan' => 'Penggelapan',
                        'Pengeroyokan' => 'Pengeroyokan',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListIntegrasis::route('/'),
            'create' => Pages\CreateIntegrasi::route('/create'),
            'edit' => Pages\EditIntegrasi::route('/{record}/edit'),
        ];
    }
}
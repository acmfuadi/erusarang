<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ComplaintResource\Pages;
use App\Models\Complaint;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Filament\Notifications\Actions\Action;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class ComplaintResource extends Resource
{
    protected static ?string $model = Complaint::class;

    protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    
    protected static ?string $navigationGroup = 'Layanan Publik';

    protected static ?string $modelLabel = 'Pengaduan Masyarakat';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Pelapor')
                    ->schema([
                        Forms\Components\TextInput::make('nama_pelapor')
                            ->label('Nama Pelapor')
                            ->placeholder('Anonim')
                            ->disabled(),
                        Forms\Components\TextInput::make('whatsapp')
                            ->label('Nomor WhatsApp')
                            ->disabled()
                            ->suffixIcon('heroicon-m-chat-bubble-left-right'),
                    ])->columns(2),

                Forms\Components\Section::make('Detail Laporan')
                    ->schema([
                        Forms\Components\TextInput::make('kategori')
                            ->label('Jenis Pelanggaran')
                            ->disabled(),
                        Forms\Components\TextInput::make('waktu_kejadian')
                            ->label('Waktu Kejadian')
                            ->disabled(),
                        Forms\Components\TextInput::make('lokasi')
                            ->label('Tempat Kejadian')
                            ->disabled()
                            ->columnSpanFull(),
                        Forms\Components\Textarea::make('isi_laporan')
                            ->label('Kronologi Kejadian')
                            ->disabled()
                            ->rows(5)
                            ->columnSpanFull(),
                    ])->columns(2),

                Forms\Components\Section::make('Verifikasi & Bukti')
                    ->schema([
                        Forms\Components\FileUpload::make('lampiran')
                            ->label('File Bukti (Gambar/PDF)')
                            ->directory('complaints')
                            ->visibility('public')
                            ->openable()
                            ->downloadable()
                            ->disabled(),
                        Forms\Components\Select::make('status')
                            ->label('Status Penanganan')
                            ->options([
                                'pending' => 'Pending (Menunggu)',
                                'proses' => 'Sedang Diproses',
                                'selesai' => 'Selesai / Teratasi',
                            ])
                            ->required()
                            ->native(false),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Masuk Pada')
                    ->dateTime('d M Y H:i')
                    ->sortable()
                    ->color('gray'),
                Tables\Columns\TextColumn::make('nama_pelapor')
                    ->label('Pelapor')
                    ->searchable()
                    ->placeholder('Anonim')
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('kategori')
                    ->label('Kategori')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pungli' => 'danger',
                        'pelayanan' => 'info',
                        'disiplin' => 'warning',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('whatsapp')
                    ->label('WhatsApp')
                    ->copyable()
                    ->copyMessage('Nomor disalin'),
                
                // Kolom Update Status Interaktif
                Tables\Columns\SelectColumn::make('status')
                    ->label('Update Status')
                    ->options([
                        'pending' => 'Pending',
                        'proses' => 'Proses',
                        'selesai' => 'Selesai',
                    ])
                    ->afterStateUpdated(function ($record, $state) {
                        if ($state === 'selesai') {
                            $pesan = "Halo " . ($record->nama_pelapor ?? 'Bapak/Ibu') . ", laporan Anda mengenai *" . $record->kategori . "* di " . $record->lokasi . " telah selesai kami tindak lanjuti. Terima kasih.";
                            $urlWa = "https://wa.me/" . $record->whatsapp . "?text=" . urlencode($pesan);

                            Notification::make()
                                ->title('Laporan Selesai!')
                                ->body('Klik tombol di bawah untuk kirim konfirmasi ke warga.')
                                ->success()
                                ->persistent()
                                ->actions([
                                    Action::make('kirim_wa')
                                        ->label('Kirim WhatsApp')
                                        ->url($urlWa)
                                        ->openUrlInNewTab()
                                        ->color('success')
                                        ->icon('heroicon-m-chat-bubble-left-right'),
                                ])
                                ->send();
                        }
                    }),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'proses' => 'Proses',
                        'selesai' => 'Selesai',
                    ]),
                Tables\Filters\SelectFilter::make('kategori')
                    ->options([
                        'pungli' => 'Pungli',
                        'pelayanan' => 'Pelayanan',
                        'disiplin' => 'Disiplin',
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

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListComplaints::route('/'),
            'create' => Pages\CreateComplaint::route('/create'),
            'edit' => Pages\EditComplaint::route('/{record}/edit'),
        ];
    }
}
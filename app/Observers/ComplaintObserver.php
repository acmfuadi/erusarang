<?php

namespace App\Observers;

use App\Models\Complaint;
use Filament\Notifications\Notification;
use Filament\Notifications\Actions\Action;

class ComplaintObserver
{
    public function updated(Complaint $complaint): void
    {
        // Jika status berubah menjadi 'selesai'
        if ($complaint->isDirty('status') && $complaint->status === 'selesai') {
            
            $pesan = "Halo " . ($complaint->nama_pelapor ?? 'Bapak/Ibu') . ", laporan Anda mengenai *" . $complaint->kategori . "* di " . $complaint->lokasi . " telah selesai kami tindak lanjuti. Terima kasih.";
            
            $urlWa = "https://wa.me/" . $complaint->whatsapp . "?text=" . urlencode($pesan);

            // Munculkan notifikasi di dashboard Filament
            Notification::make()
                ->title('Laporan Selesai!')
                ->body('Status sudah diperbarui. Silakan klik tombol untuk kirim WA ke pelapor.')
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
                ->sendToDatabase(auth()->user());
        }
    }
}
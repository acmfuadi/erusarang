<?php

namespace App\Filament\Resources\GalleryResource\Pages;

use App\Filament\Resources\GalleryResource;
use Filament\Resources\Pages\EditRecord;

class EditGallery extends EditRecord
{
    protected static string $resource = GalleryResource::class;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        // Tampilkan kembali data ke field yang sesuai
        if ($data['type'] === 'foto') {
            $data['foto_path'] = $data['path'];
        } else {
            $data['video_path'] = $data['path'];
        }
        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        // Pastikan saat simpan, data kembali masuk ke kolom 'path'
        $data['path'] = ($data['type'] === 'foto') ? $data['foto_path'] : $data['video_path'];
        return $data;
    }
}
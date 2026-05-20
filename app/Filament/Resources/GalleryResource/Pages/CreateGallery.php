<?php

namespace App\Filament\Resources\GalleryResource\Pages;

use App\Filament\Resources\GalleryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateGallery extends CreateRecord
{
    protected static string $resource = GalleryResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Masukkan data dari field sementara ke kolom 'path' database
        $data['path'] = ($data['type'] === 'foto') ? $data['foto_path'] : $data['video_path'];

        return $data;
    }
}
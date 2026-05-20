<?php

namespace App\Filament\Resources\IntegrasiResource\Pages;

use App\Filament\Resources\IntegrasiResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIntegrasi extends EditRecord
{
    protected static string $resource = IntegrasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

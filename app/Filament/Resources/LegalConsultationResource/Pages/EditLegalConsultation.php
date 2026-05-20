<?php

namespace App\Filament\Resources\LegalConsultationResource\Pages;

use App\Filament\Resources\LegalConsultationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditLegalConsultation extends EditRecord
{
    protected static string $resource = LegalConsultationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\LegalConsultationResource\Pages;

use App\Filament\Resources\LegalConsultationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLegalConsultations extends ListRecords
{
    protected static string $resource = LegalConsultationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

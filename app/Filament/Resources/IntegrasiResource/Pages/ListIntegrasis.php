<?php

namespace App\Filament\Resources\IntegrasiResource\Pages;

use App\Filament\Resources\IntegrasiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListIntegrasis extends ListRecords
{
    protected static string $resource = IntegrasiResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}

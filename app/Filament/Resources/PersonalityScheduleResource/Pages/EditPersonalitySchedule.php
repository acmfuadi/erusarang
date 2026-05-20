<?php

namespace App\Filament\Resources\PersonalityScheduleResource\Pages;

use App\Filament\Resources\PersonalityScheduleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPersonalitySchedule extends EditRecord
{
    protected static string $resource = PersonalityScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}

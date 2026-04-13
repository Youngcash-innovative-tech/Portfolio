<?php

namespace App\Filament\Resources\NewDesigns\Pages;

use App\Filament\Resources\NewDesigns\NewDesignResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageNewDesigns extends ManageRecords
{
    protected static string $resource = NewDesignResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

<?php

namespace App\Filament\Resources\Carousals\Pages;

use App\Filament\Resources\Carousals\CarousalResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCarousals extends ListRecords
{
    protected static string $resource = CarousalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

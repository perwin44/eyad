<?php

namespace App\Filament\Resources\Carousals\Pages;

use App\Filament\Resources\Carousals\CarousalResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCarousal extends EditRecord
{
    protected static string $resource = CarousalResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

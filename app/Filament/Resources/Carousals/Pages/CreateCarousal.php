<?php

namespace App\Filament\Resources\Carousals\Pages;

use App\Filament\Resources\Carousals\CarousalResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCarousal extends CreateRecord
{
    protected static string $resource = CarousalResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

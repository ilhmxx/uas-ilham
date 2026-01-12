<?php

namespace App\Filament\Resources\PendaftaranOlimpiades\Pages;

use App\Filament\Resources\PendaftaranOlimpiades\PendaftaranOlimpiadeResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListPendaftaranOlimpiades extends ListRecords
{
    protected static string $resource = PendaftaranOlimpiadeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

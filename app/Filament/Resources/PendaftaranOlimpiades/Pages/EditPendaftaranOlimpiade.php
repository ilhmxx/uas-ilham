<?php

namespace App\Filament\Resources\PendaftaranOlimpiades\Pages;

use App\Filament\Resources\PendaftaranOlimpiades\PendaftaranOlimpiadeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditPendaftaranOlimpiade extends EditRecord
{
    protected static string $resource = PendaftaranOlimpiadeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

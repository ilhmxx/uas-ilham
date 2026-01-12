<?php

namespace App\Filament\Resources\PendaftaranOlimpiades;

use App\Filament\Resources\PendaftaranOlimpiades\Pages\CreatePendaftaranOlimpiade;
use App\Filament\Resources\PendaftaranOlimpiades\Pages\EditPendaftaranOlimpiade;
use App\Filament\Resources\PendaftaranOlimpiades\Pages\ListPendaftaranOlimpiades;
use App\Filament\Resources\PendaftaranOlimpiades\Schemas\PendaftaranOlimpiadeForm;
use App\Filament\Resources\PendaftaranOlimpiades\Tables\PendaftaranOlimpiadesTable;
use App\Models\PendaftaranOlimpiade;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class PendaftaranOlimpiadeResource extends Resource
{
    protected static ?string $model = PendaftaranOlimpiade::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return PendaftaranOlimpiadeForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PendaftaranOlimpiadesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPendaftaranOlimpiades::route('/'),
            'create' => CreatePendaftaranOlimpiade::route('/create'),
            'edit' => EditPendaftaranOlimpiade::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\Resources\FileRequests\Pages;

use App\Filament\Resources\FileRequests\FileRequestResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditFileRequest extends EditRecord
{
    protected static string $resource = FileRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

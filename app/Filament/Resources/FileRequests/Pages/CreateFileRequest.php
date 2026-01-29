<?php

namespace App\Filament\Resources\FileRequests\Pages;

use App\Filament\Resources\FileRequests\FileRequestResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFileRequest extends CreateRecord
{
    protected static string $resource = FileRequestResource::class;
}

<?php

namespace App\Filament\Resources\FileRequests\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FileRequestForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->required(),
            ]);
    }
}

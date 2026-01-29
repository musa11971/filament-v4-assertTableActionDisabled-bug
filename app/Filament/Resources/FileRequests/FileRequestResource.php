<?php

namespace App\Filament\Resources\FileRequests;

use App\Filament\Resources\FileRequests\Pages\CreateFileRequest;
use App\Filament\Resources\FileRequests\Pages\EditFileRequest;
use App\Filament\Resources\FileRequests\Pages\ListFileRequests;
use App\Filament\Resources\FileRequests\Schemas\FileRequestForm;
use App\Filament\Resources\FileRequests\Tables\FileRequestsTable;
use App\Models\FileRequest;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class FileRequestResource extends Resource
{
    protected static ?string $model = FileRequest::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return FileRequestForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FileRequestsTable::configure($table);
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
            'index' => ListFileRequests::route('/'),
            'create' => CreateFileRequest::route('/create'),
            'edit' => EditFileRequest::route('/{record}/edit'),
        ];
    }
}

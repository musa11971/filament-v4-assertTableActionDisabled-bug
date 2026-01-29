<?php

namespace App\Filament\Actions;

use App\Models\FileRequest;
use Filament\Actions\Action;

class ApproveFileRequestAction
{
    public static function make(): Action
    {
        return Action::make('approve')
            ->button()
            ->modalHeading('Approve File Request')
            ->modalDescription('Are you sure you want to approve this file request?')
            ->disabled(fn (FileRequest $record) => strlen($record->name) < 4)
            ->schema(function (FileRequest $record) {
                return [/* Fields here */];
            });
    }
}

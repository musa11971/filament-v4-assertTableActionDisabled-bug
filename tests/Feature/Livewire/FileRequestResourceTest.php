<?php

use App\Filament\Resources\FileRequests\Pages\ListFileRequests;
use App\Models\FileRequest;

// Test that was working in v3:
it('v3 - cannot approve a FileRequest with name shorter than 4 chars', function () {
    $fileRequest = FileRequest::factory()->create([
        'name' => 'abc'
    ]);

    Livewire::test(ListFileRequests::class)
        ->assertTableActionDisabled('approve', record: $fileRequest);
    //      ^ This method is deprecated.
    // The new method `assertActionDisabled` does not provide the same capability.
    // It does not allow me to provide a specific record to check against.
});

// Test refactored for v4:
it('v4 - cannot approve a FileRequest with name shorter than 4 chars', function () {
    $fileRequest = FileRequest::factory()->create([
        'name' => 'abc'
    ]);

    Livewire::test(ListFileRequests::class)
        ->assertActionDisabled('approve');
    //    ^ Note that I cannot specify the record here.
    // This is a limitation in the current version of Filament v4/5
});

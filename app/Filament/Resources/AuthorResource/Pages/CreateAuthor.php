<?php

namespace App\Filament\Resources\AuthorResource\Pages;

use App\Filament\Resources\AuthorResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Notifications\Notification;

class CreateAuthor extends CreateRecord
{
    protected static string $resource = AuthorResource::class;

    protected function afterCreate(): void
    {
        $record = $this->record; // newly created Author

        Notification::make()
            ->title('Author Created')
            ->body("Author {$record->first_name} {$record->last_name} was created successfully!")
            ->success()
            ->send();
    }
}

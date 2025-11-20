<?php

namespace App\Filament\Resources\CourseLoads\Pages;

use App\Filament\Resources\CourseLoads\CourseLoadResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCourseLoad extends EditRecord
{
    protected static string $resource = CourseLoadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}

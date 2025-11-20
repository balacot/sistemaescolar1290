<?php

namespace App\Filament\Resources\CourseLoads\Pages;

use App\Filament\Resources\CourseLoads\CourseLoadResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCourseLoads extends ListRecords
{
    protected static string $resource = CourseLoadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}

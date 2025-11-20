<?php

namespace App\Filament\Resources\CourseLoads;

use App\Filament\Resources\CourseLoads\Pages\CreateCourseLoad;
use App\Filament\Resources\CourseLoads\Pages\EditCourseLoad;
use App\Filament\Resources\CourseLoads\Pages\ListCourseLoads;
use App\Filament\Resources\CourseLoads\Schemas\CourseLoadForm;
use App\Filament\Resources\CourseLoads\Tables\CourseLoadsTable;
use App\Models\CourseLoad;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class CourseLoadResource extends Resource
{
    protected static ?string $model = CourseLoad::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return CourseLoadForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return CourseLoadsTable::configure($table);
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
            'index' => ListCourseLoads::route('/'),
            'create' => CreateCourseLoad::route('/create'),
            'edit' => EditCourseLoad::route('/{record}/edit'),
        ];
    }
}

<?php

namespace App\Filament\School\Resources\SubjectTeacherResource\Pages;

use App\Filament\School\Resources\SubjectTeacherResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSubjectTeacher extends CreateRecord
{
    protected static string $resource = SubjectTeacherResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}

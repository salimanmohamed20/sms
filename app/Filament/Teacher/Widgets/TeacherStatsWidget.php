<?php

namespace App\Filament\Teacher\Widgets;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\SubjectTeacher;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class TeacherStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $teacher = Auth::user()->teacher;

        if (!$teacher) {
            return [
                Stat::make('Status', 'No teacher profile')
                    ->description('Contact admin')
                    ->color('danger'),
            ];
        }

        $myStudents = Student::where('teacher_id', $teacher->id)->count();
        $mySubjects = SubjectTeacher::where('teacher_id', $teacher->id)->count();
        $myClasses = SubjectTeacher::where('teacher_id', $teacher->id)
            ->distinct('class_room_id')
            ->count('class_room_id');

        $todayAttendance = Attendance::whereHas('classRoom.subjectTeachers', function ($query) use ($teacher) {
            $query->where('teacher_id', $teacher->id);
        })->whereDate('date', today())->count();

        return [
            Stat::make('My Students', $myStudents)
                ->description('Students assigned to you')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('primary'),

            Stat::make('My Classes', $myClasses)
                ->description('Classes you teach')
                ->descriptionIcon('heroicon-m-building-library')
                ->color('success'),

            Stat::make('My Subjects', $mySubjects)
                ->description('Subject assignments')
                ->descriptionIcon('heroicon-m-book-open')
                ->color('warning'),

            Stat::make('Today\'s Attendance', $todayAttendance)
                ->description('Records taken today')
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color('info'),
        ];
    }
}

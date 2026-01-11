<?php

namespace App\Filament\Teacher\Resources;

use App\Filament\Teacher\Resources\AttendanceResource\Pages;
use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\Student;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class AttendanceResource extends Resource
{
    protected static ?string $model = Attendance::class;

    protected static ?string $slug = 'attendance';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    public static function form(Schema $schema): Schema
    {
        $teacher = Auth::user()->teacher;
        $classRoomIds = $teacher?->subjectTeachers()->pluck('class_room_id')->unique() ?? collect();

        return $schema
            ->components([
                Select::make('class_room_id')
                    ->options(ClassRoom::whereIn('id', $classRoomIds)->pluck('name', 'id'))
                    ->required()
                    ->searchable()
                    ->live(),

                DatePicker::make('date')
                    ->required()
                    ->default(now()),

                Repeater::make('students')
                    ->relationship()
                    ->schema([
                        Select::make('student_id')
                            ->options(function (Get $get) {
                                $classRoomId = $get('../../class_room_id');
                                if (!$classRoomId) {
                                    return [];
                                }
                                return Student::where('class_room_id', $classRoomId)
                                    ->where('status', 'active')
                                    ->pluck('name', 'id');
                            })
                            ->required()
                            ->searchable()
                            ->label('Student'),

                        Toggle::make('is_present')
                            ->default(true)
                            ->label('Present'),
                    ])
                    ->columns(2)
                    ->columnSpanFull()
                    ->defaultItems(0)
                    ->addActionLabel('Add Student'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('date')
                    ->date()
                    ->sortable(),

                TextColumn::make('classRoom.name')
                    ->label('Class')
                    ->sortable()
                    ->searchable(),

                TextColumn::make('students_count')
                    ->counts('students')
                    ->label('Total'),

                TextColumn::make('present_count')
                    ->state(function (Attendance $record): int {
                        return $record->students()->wherePivot('is_present', true)->count();
                    })
                    ->label('Present'),

                TextColumn::make('absent_count')
                    ->state(function (Attendance $record): int {
                        return $record->students()->wherePivot('is_present', false)->count();
                    })
                    ->label('Absent'),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('class_room_id')
                    ->relationship('classRoom', 'name')
                    ->label('Class')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAttendances::route('/'),
            'create' => Pages\CreateAttendance::route('/create'),
            'edit' => Pages\EditAttendance::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $teacher = Auth::user()->teacher;
        $classRoomIds = $teacher?->subjectTeachers()->pluck('class_room_id')->unique() ?? collect();

        return parent::getEloquentQuery()
            ->whereIn('class_room_id', $classRoomIds);
    }
}

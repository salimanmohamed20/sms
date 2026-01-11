<?php

namespace App\Filament\Parent\Resources;

use App\Filament\Parent\Resources\AttendanceResource\Pages;
use App\Models\Attendance;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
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

    protected static ?string $navigationLabel = 'Attendance Records';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Attendance Details')
                    ->schema([
                        TextEntry::make('date')
                            ->date(),
                        TextEntry::make('classRoom.name')
                            ->label('Class'),
                    ])
                    ->columns(2),

                Section::make('Student Attendance')
                    ->schema([
                        RepeatableEntry::make('students')
                            ->schema([
                                TextEntry::make('name'),
                                TextEntry::make('pivot.is_present')
                                    ->label('Status')
                                    ->formatStateUsing(fn($state) => $state ? 'Present' : 'Absent')
                                    ->badge()
                                    ->color(fn($state) => $state ? 'success' : 'danger'),
                            ])
                            ->columns(2),
                    ]),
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
                    ->sortable(),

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
            ])
            ->filters([
                SelectFilter::make('class_room_id')
                    ->relationship('classRoom', 'name')
                    ->label('Class')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                ViewAction::make(),
            ])
            ->defaultSort('date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAttendances::route('/'),
            'view' => Pages\ViewAttendance::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $user = Auth::user();
        $guardian = $user->guardian;

        if (!$guardian) {
            return parent::getEloquentQuery()->whereRaw('1 = 0');
        }

        $studentIds = $guardian->students()->pluck('students.id');

        return parent::getEloquentQuery()
            ->whereHas('students', function (Builder $query) use ($studentIds) {
                $query->whereIn('students.id', $studentIds);
            });
    }
}

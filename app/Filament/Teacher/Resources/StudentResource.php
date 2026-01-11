<?php

namespace App\Filament\Teacher\Resources;

use App\Filament\Teacher\Resources\StudentResource\Pages;
use App\Models\Student;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class StudentResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static ?string $slug = 'my-students';

    protected static ?string $navigationLabel = 'My Students';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    public static function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Student Information')
                    ->schema([
                        TextEntry::make('name'),
                        TextEntry::make('admission_number'),
                        TextEntry::make('gender')
                            ->badge(),
                        TextEntry::make('birth_date')
                            ->date(),
                        TextEntry::make('classRoom.name')
                            ->label('Class'),
                        TextEntry::make('academicYear.name')
                            ->label('Academic Year'),
                        TextEntry::make('status')
                            ->badge()
                            ->color(fn(string $state): string => match ($state) {
                                'active' => 'success',
                                default => 'gray',
                            }),
                    ])
                    ->columns(2),

                Section::make('Parents/Guardians')
                    ->schema([
                        TextEntry::make('guardians.user.name')
                            ->label('Guardian Names')
                            ->listWithLineBreaks(),
                        TextEntry::make('guardians.phone')
                            ->label('Contact Numbers')
                            ->listWithLineBreaks(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('admission_number')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('gender')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'male' => 'info',
                        'female' => 'pink',
                        default => 'gray',
                    }),

                TextColumn::make('classRoom.name')
                    ->label('Class')
                    ->sortable(),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'active' => 'success',
                        default => 'gray',
                    }),
            ])
            ->filters([
                SelectFilter::make('class_room_id')
                    ->relationship('classRoom', 'name')
                    ->label('Class')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('status')
                    ->options([
                        'active' => 'Active',
                        'inactive' => 'Inactive',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStudents::route('/'),
            'view' => Pages\ViewStudent::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $user = Auth::user();
        $teacher = $user->teacher;

        return parent::getEloquentQuery()
            ->when($teacher, function (Builder $query) use ($teacher) {
                $query->where('teacher_id', $teacher->id);
            });
    }
}

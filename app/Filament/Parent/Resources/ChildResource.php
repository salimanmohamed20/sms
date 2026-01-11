<?php

namespace App\Filament\Parent\Resources;

use App\Filament\Parent\Resources\ChildResource\Pages;
use App\Models\Student;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ChildResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static ?string $slug = 'my-children';

    protected static ?string $navigationLabel = 'My Children';

    protected static ?string $modelLabel = 'Child';

    protected static ?string $pluralModelLabel = 'Children';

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
                        TextEntry::make('classRoom.grade.name')
                            ->label('Grade'),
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

                Section::make('Class Teacher')
                    ->schema([
                        TextEntry::make('teacher.name')
                            ->label('Name'),
                        TextEntry::make('teacher.phone')
                            ->label('Phone'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('admission_number')
                    ->searchable(),

                TextColumn::make('classRoom.name')
                    ->label('Class')
                    ->sortable(),

                TextColumn::make('classRoom.grade.name')
                    ->label('Grade')
                    ->sortable(),

                TextColumn::make('teacher.name')
                    ->label('Class Teacher'),

                TextColumn::make('status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'active' => 'success',
                        default => 'gray',
                    }),
            ])
            ->recordActions([
                ViewAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListChildren::route('/'),
            'view' => Pages\ViewChild::route('/{record}'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $user = Auth::user();
        $guardian = $user->guardian;

        return parent::getEloquentQuery()
            ->when($guardian, function (Builder $query) use ($guardian) {
                $query->whereHas('guardians', function (Builder $q) use ($guardian) {
                    $q->where('guardians.id', $guardian->id);
                });
            });
    }
}

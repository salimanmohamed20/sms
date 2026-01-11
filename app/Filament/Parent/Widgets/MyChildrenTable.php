<?php

namespace App\Filament\Parent\Widgets;

use App\Models\Student;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\Auth;

class MyChildrenTable extends BaseWidget
{
    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $guardian = Auth::user()->guardian;
        $studentIds = $guardian ? $guardian->students->pluck('id') : [];

        return $table
            ->query(
                Student::query()
                    ->whereIn('id', $studentIds)
                    ->with(['classRoom', 'teacher'])
            )
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('admission_number')
                    ->label('Adm No.'),
                Tables\Columns\TextColumn::make('classRoom.name')
                    ->label('Class'),
                Tables\Columns\TextColumn::make('teacher.name')
                    ->label('Class Teacher'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'danger',
                        'graduated' => 'warning',
                        default => 'gray',
                    }),
            ])
            ->paginated(false);
    }
}

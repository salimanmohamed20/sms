<?php

namespace App\Filament\Teacher\Pages;

use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\Student;
use BackedEnum;
use Carbon\Carbon;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;

class TakeAttendance extends Page implements HasForms
{
    use InteractsWithForms;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentCheck;

    protected string $view = 'filament.teacher.pages.take-attendance';

    protected static ?string $navigationLabel = 'Take Attendance';

    protected static ?string $title = 'Attendance';

    protected static ?int $navigationSort = 1;

    public ?string $class_room_id = null;
    public ?string $selectedDate = null;
    public ?string $weekStart = null;
    public array $attendance = [];
    public string $searchQuery = '';

    public function mount(): void
    {
        $this->selectedDate = now()->format('Y-m-d');
        $this->weekStart = now()->startOfWeek()->format('Y-m-d');
    }

    #[Computed]
    public function myClassRooms(): \Illuminate\Support\Collection
    {
        $teacher = Auth::user()->teacher;

        if (!$teacher) {
            return collect();
        }

        $classRoomIds = $teacher->subjectTeachers()->pluck('class_room_id')->unique();

        return ClassRoom::whereIn('id', $classRoomIds)
            ->with('grade')
            ->get()
            ->mapWithKeys(fn($class) => [$class->id => $class->grade->name . ' - ' . $class->name]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('class_room_id')
                    ->label('Class')
                    ->options($this->myClassRooms)
                    ->searchable()
                    ->placeholder('Select Class')
                    ->live()
                    ->afterStateUpdated(fn() => $this->loadAttendance()),
            ]);
    }

    #[Computed]
    public function weekDays(): array
    {
        $start = Carbon::parse($this->weekStart);
        $days = [];

        for ($i = 0; $i < 7; $i++) {
            $date = $start->copy()->addDays($i);
            $days[] = [
                'date' => $date->format('Y-m-d'),
                'day' => $date->format('D'),
                'dayNum' => $date->format('d'),
                'isToday' => $date->isToday(),
                'isWeekend' => $date->isWeekend(),
                'isSelected' => $date->format('Y-m-d') === $this->selectedDate,
            ];
        }

        return $days;
    }

    public function previousWeek(): void
    {
        $this->weekStart = Carbon::parse($this->weekStart)->subWeek()->format('Y-m-d');
        $this->selectedDate = Carbon::parse($this->weekStart)->format('Y-m-d');
        $this->loadAttendance();
    }

    public function nextWeek(): void
    {
        $this->weekStart = Carbon::parse($this->weekStart)->addWeek()->format('Y-m-d');
        $this->selectedDate = Carbon::parse($this->weekStart)->format('Y-m-d');
        $this->loadAttendance();
    }

    public function goToToday(): void
    {
        $this->weekStart = now()->startOfWeek()->format('Y-m-d');
        $this->selectedDate = now()->format('Y-m-d');
        $this->loadAttendance();
    }

    public function selectDate(string $date): void
    {
        $this->selectedDate = $date;
        $this->loadAttendance();
    }

    #[Computed]
    public function students(): \Illuminate\Database\Eloquent\Collection
    {
        if (!$this->class_room_id) {
            return collect();
        }

        $query = Student::where('class_room_id', $this->class_room_id)
            ->where('status', 'active')
            ->orderBy('name');

        if ($this->searchQuery) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->searchQuery . '%')
                    ->orWhere('admission_number', 'like', '%' . $this->searchQuery . '%');
            });
        }

        return $query->get();
    }

    #[Computed]
    public function existingAttendance(): ?Attendance
    {
        if (!$this->class_room_id || !$this->selectedDate) {
            return null;
        }

        return Attendance::where('class_room_id', $this->class_room_id)
            ->whereDate('date', $this->selectedDate)
            ->first();
    }

    public function loadAttendance(): void
    {
        $this->attendance = [];

        if ($this->existingAttendance) {
            $records = $this->existingAttendance->students()->get();
            foreach ($records as $student) {
                $this->attendance[$student->id] = $student->pivot->is_present;
            }
        } else {
            foreach ($this->students as $student) {
                $this->attendance[$student->id] = true;
            }
        }
    }

    public function toggleAttendance(int $studentId): void
    {
        $this->attendance[$studentId] = !($this->attendance[$studentId] ?? true);
    }

    public function markAllPresent(): void
    {
        foreach ($this->students as $student) {
            $this->attendance[$student->id] = true;
        }
    }

    public function markAllAbsent(): void
    {
        foreach ($this->students as $student) {
            $this->attendance[$student->id] = false;
        }
    }

    public function saveAttendance(): void
    {
        if (!$this->class_room_id || !$this->selectedDate) {
            Notification::make()
                ->title('Please select a class')
                ->danger()
                ->send();
            return;
        }

        $attendance = Attendance::firstOrCreate(
            [
                'class_room_id' => $this->class_room_id,
                'date' => $this->selectedDate,
            ],
            [
                'tenant_id' => Auth::user()->tenant_id,
            ]
        );

        $syncData = [];
        foreach ($this->attendance as $studentId => $isPresent) {
            $syncData[$studentId] = ['is_present' => $isPresent];
        }

        $attendance->students()->sync($syncData);

        Notification::make()
            ->title('Attendance saved successfully!')
            ->success()
            ->send();
    }

    public function getStats(): array
    {
        $total = count($this->attendance);
        $present = count(array_filter($this->attendance));
        $absent = $total - $present;

        return [
            'total' => $total,
            'present' => $present,
            'absent' => $absent,
            'percentage' => $total > 0 ? round(($present / $total) * 100, 1) : 0,
        ];
    }

    #[Computed]
    public function currentMonth(): string
    {
        return Carbon::parse($this->weekStart)->format('F Y');
    }

    #[Computed]
    public function selectedClassRoom(): ?ClassRoom
    {
        if (!$this->class_room_id) {
            return null;
        }

        return ClassRoom::with('grade')->find($this->class_room_id);
    }
}

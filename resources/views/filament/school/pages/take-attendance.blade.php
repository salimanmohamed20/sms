<x-filament-panels::page>
    <div class="flex flex-col lg:flex-row gap-6">
        {{-- Left Sidebar - Calendar & Stats --}}
        <div class="w-full lg:w-80 space-y-4">
            {{-- Class Selector --}}
            <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-3">Select Class</h3>
                {{ $this->form }}
            </div>

            {{-- Mini Calendar --}}
            <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                {{-- Month Navigation --}}
                <div class="flex items-center justify-between mb-4">
                    <button wire:click="previousWeek" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition">
                        <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                    </button>
                    <div class="text-center">
                        <h3 class="font-semibold text-gray-900 dark:text-white">{{ $this->currentMonth }}</h3>
                        <button wire:click="goToToday" class="text-xs text-primary-600 hover:text-primary-700 dark:text-primary-400">
                            Go to Today
                        </button>
                    </div>
                    <button wire:click="nextWeek" class="p-2 hover:bg-gray-100 dark:hover:bg-gray-800 rounded-lg transition">
                        <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>
                </div>

                {{-- Week Days --}}
                <div class="grid grid-cols-7 gap-1">
                    @foreach($this->weekDays as $day)
                        <button
                            wire:click="selectDate('{{ $day['date'] }}')"
                            @class([
                                'flex flex-col items-center p-2 rounded-lg transition-all',
                                'bg-primary-600 text-white shadow-lg' => $day['isSelected'],
                                'bg-gray-100 dark:bg-gray-800 text-gray-400' => $day['isWeekend'] && !$day['isSelected'],
                                'hover:bg-gray-100 dark:hover:bg-gray-800' => !$day['isSelected'] && !$day['isWeekend'],
                                'ring-2 ring-primary-400 ring-offset-2 dark:ring-offset-gray-900' => $day['isToday'] && !$day['isSelected'],
                            ])
                        >
                            <span class="text-xs font-medium {{ $day['isSelected'] ? 'text-primary-100' : 'text-gray-500 dark:text-gray-400' }}">
                                {{ $day['day'] }}
                            </span>
                            <span class="text-lg font-bold {{ $day['isSelected'] ? 'text-white' : 'text-gray-900 dark:text-white' }}">
                                {{ $day['dayNum'] }}
                            </span>
                        </button>
                    @endforeach
                </div>
            </div>

            {{-- Stats --}}
            @if($this->class_room_id && $this->students->count() > 0)
                @php $stats = $this->getStats(); @endphp
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                    <h3 class="text-sm font-medium text-gray-500 dark:text-gray-400 mb-4">Today's Summary</h3>

                    {{-- Circular Progress --}}
                    <div class="flex justify-center mb-4">
                        <div class="relative w-32 h-32">
                            <svg class="w-32 h-32 transform -rotate-90">
                                <circle cx="64" cy="64" r="56" stroke="currentColor" stroke-width="12" fill="none" class="text-gray-200 dark:text-gray-700"/>
                                <circle cx="64" cy="64" r="56" stroke="currentColor" stroke-width="12" fill="none"
                                    class="text-primary-600"
                                    stroke-dasharray="{{ 2 * 3.14159 * 56 }}"
                                    stroke-dashoffset="{{ 2 * 3.14159 * 56 * (1 - $stats['percentage'] / 100) }}"
                                    stroke-linecap="round"/>
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-2xl font-bold text-gray-900 dark:text-white">{{ $stats['percentage'] }}%</span>
                                <span class="text-xs text-gray-500">Attendance</span>
                            </div>
                        </div>
                    </div>

                    {{-- Stats Grid --}}
                    <div class="grid grid-cols-3 gap-2 text-center">
                        <div class="bg-gray-50 dark:bg-gray-800 rounded-lg p-3">
                            <div class="text-xl font-bold text-gray-900 dark:text-white">{{ $stats['total'] }}</div>
                            <div class="text-xs text-gray-500">Total</div>
                        </div>
                        <div class="bg-success-50 dark:bg-success-900/30 rounded-lg p-3">
                            <div class="text-xl font-bold text-success-600">{{ $stats['present'] }}</div>
                            <div class="text-xs text-success-600">Present</div>
                        </div>
                        <div class="bg-danger-50 dark:bg-danger-900/30 rounded-lg p-3">
                            <div class="text-xl font-bold text-danger-600">{{ $stats['absent'] }}</div>
                            <div class="text-xs text-danger-600">Absent</div>
                        </div>
                    </div>
                </div>

                {{-- Quick Actions --}}
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 space-y-2">
                    <button wire:click="markAllPresent" class="w-full flex items-center justify-center gap-2 px-4 py-2 bg-success-50 hover:bg-success-100 dark:bg-success-900/30 dark:hover:bg-success-900/50 text-success-700 dark:text-success-400 rounded-lg transition font-medium text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Mark All Present
                    </button>
                    <button wire:click="markAllAbsent" class="w-full flex items-center justify-center gap-2 px-4 py-2 bg-danger-50 hover:bg-danger-100 dark:bg-danger-900/30 dark:hover:bg-danger-900/50 text-danger-700 dark:text-danger-400 rounded-lg transition font-medium text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Mark All Absent
                    </button>
                </div>
            @endif
        </div>

        {{-- Main Content - Student List --}}
        <div class="flex-1">
            @if($this->class_room_id)
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700">
                    {{-- Header --}}
                    <div class="p-4 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                            <div>
                                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                                    {{ $this->selectedClassRoom?->grade?->name }} - {{ $this->selectedClassRoom?->name }}
                                </h2>
                                <p class="text-sm text-gray-500">
                                    {{ \Carbon\Carbon::parse($this->selectedDate)->format('l, F j, Y') }}
                                    @if($this->existingAttendance)
                                        <span class="inline-flex items-center ml-2 px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                            Saved
                                        </span>
                                    @endif
                                </p>
                            </div>
                            <div class="flex items-center gap-2">
                                {{-- Search --}}
                                <div class="relative">
                                    <input
                                        type="text"
                                        wire:model.live.debounce.300ms="searchQuery"
                                        placeholder="Search students..."
                                        class="w-full sm:w-64 pl-10 pr-4 py-2 text-sm border border-gray-300 dark:border-gray-600 rounded-lg bg-white dark:bg-gray-800 text-gray-900 dark:text-white placeholder-gray-500 focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                                    >
                                    <svg class="absolute left-3 top-2.5 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Student List --}}
                    @if($this->students->count() > 0)
                        <div class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($this->students as $index => $student)
                                <div
                                    wire:click="toggleAttendance({{ $student->id }})"
                                    class="flex items-center gap-4 p-4 cursor-pointer transition-colors hover:bg-gray-50 dark:hover:bg-gray-800"
                                >
                                    {{-- Index --}}
                                    <div class="w-8 h-8 flex items-center justify-center rounded-full bg-gray-100 dark:bg-gray-800 text-sm font-medium text-gray-600 dark:text-gray-400">
                                        {{ $index + 1 }}
                                    </div>

                                    {{-- Avatar --}}
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center text-white font-semibold text-sm
                                        {{ $student->gender === 'male' ? 'bg-blue-500' : 'bg-pink-500' }}">
                                        {{ strtoupper(substr($student->name, 0, 2)) }}
                                    </div>

                                    {{-- Info --}}
                                    <div class="flex-1 min-w-0">
                                        <p class="font-medium text-gray-900 dark:text-white truncate">
                                            {{ $student->name }}
                                        </p>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ $student->admission_number }}
                                        </p>
                                    </div>

                                    {{-- Status Toggle --}}
                                    <div class="flex items-center gap-3">
                                        @if($this->attendance[$student->id] ?? true)
                                            <span class="hidden sm:inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-success-100 text-success-700 dark:bg-success-900/50 dark:text-success-400">
                                                Present
                                            </span>
                                            <div class="w-12 h-7 bg-success-500 rounded-full relative transition-colors">
                                                <div class="absolute right-1 top-1 w-5 h-5 bg-white rounded-full shadow transition-transform"></div>
                                            </div>
                                        @else
                                            <span class="hidden sm:inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-danger-100 text-danger-700 dark:bg-danger-900/50 dark:text-danger-400">
                                                Absent
                                            </span>
                                            <div class="w-12 h-7 bg-danger-500 rounded-full relative transition-colors">
                                                <div class="absolute left-1 top-1 w-5 h-5 bg-white rounded-full shadow transition-transform"></div>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        {{-- Footer --}}
                        <div class="p-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                                <p class="text-sm text-gray-500">
                                    Showing {{ $this->students->count() }} students
                                </p>
                                <button
                                    wire:click="saveAttendance"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 bg-primary-600 hover:bg-primary-700 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transition-all"
                                >
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    Save Attendance
                                </button>
                            </div>
                        </div>
                    @else
                        <div class="p-12 text-center">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <h3 class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">No students found</h3>
                            <p class="mt-1 text-sm text-gray-500">
                                @if($this->searchQuery)
                                    No students match your search.
                                @else
                                    This class has no active students.
                                @endif
                            </p>
                        </div>
                    @endif
                </div>
            @else
                {{-- Empty State --}}
                <div class="bg-white dark:bg-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-12">
                    <div class="text-center">
                        <div class="mx-auto w-24 h-24 bg-primary-100 dark:bg-primary-900/30 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-12 h-12 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Take Attendance</h3>
                        <p class="mt-2 text-gray-500 max-w-sm mx-auto">
                            Select a class from the dropdown to start taking attendance for your students.
                        </p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-filament-panels::page>

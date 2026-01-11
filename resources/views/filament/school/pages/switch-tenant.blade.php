<x-filament-panels::page>
    <x-filament::section>
        <x-slot name="heading">
            Current School
        </x-slot>

        @if($this->getCurrentTenant())
            <div class="flex items-center gap-4">
                <div>
                    <p class="text-lg font-semibold">{{ $this->getCurrentTenant()->name }}</p>
                    <p class="text-sm text-gray-500">
                        Plan: <span class="font-medium">{{ ucfirst($this->getCurrentTenant()->subscription_plan) }}</span>
                        | Status: <span class="font-medium">{{ ucfirst($this->getCurrentTenant()->status) }}</span>
                    </p>
                </div>
            </div>
        @else
            <p class="text-gray-500">No school selected. Please select a school below.</p>
        @endif
    </x-filament::section>

    <x-filament::section>
        <x-slot name="heading">
            Switch to Another School
        </x-slot>

        {{ $this->form }}
    </x-filament::section>

    <x-filament::section>
        <x-slot name="heading">
            Quick Actions
        </x-slot>

        <div class="flex gap-4">
            <x-filament::button
                href="{{ route('filament.admin.pages.dashboard') }}"
                tag="a"
                color="gray"
            >
                Back to Admin Panel
            </x-filament::button>
        </div>
    </x-filament::section>
</x-filament-panels::page>

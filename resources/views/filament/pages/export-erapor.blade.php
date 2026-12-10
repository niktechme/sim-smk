<x-filament-panels::page>
    <form wire:submit="export">
        {{ $this->form }}

        <x-filament::button type="submit" class="mt-4">
            Proses dan Unduh
        </x-filament::button>
    </form>
</x-filament-panels::page>

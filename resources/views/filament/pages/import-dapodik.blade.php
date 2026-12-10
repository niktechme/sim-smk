<x-filament-panels::page>
    <form wire:submit="importData">
        {{ $this->form }}

        <x-filament::button type="submit" class="mt-4">
            Impor Sekarang
        </x-filament::button>
    </form>

    @if ($importReport)
        <section class="mt-6 rounded-xl bg-white p-6 shadow dark:bg-gray-900">
            <h2 class="text-lg font-semibold">Hasil Impor</h2>

            <dl class="mt-4 grid grid-cols-3 gap-4">
                <div>
                    <dt class="text-sm text-gray-500 dark:text-gray-400">Dibuat</dt>
                    <dd class="text-2xl font-bold">{{ $importReport['created'] }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500 dark:text-gray-400">Diperbarui</dt>
                    <dd class="text-2xl font-bold">{{ $importReport['updated'] }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500 dark:text-gray-400">Error</dt>
                    <dd class="text-2xl font-bold">{{ count($importReport['errors']) }}</dd>
                </div>
            </dl>

            @if ($importReport['errors'] !== [])
                <h3 class="mt-6 font-semibold">Baris Bermasalah</h3>
                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach ($importReport['errors'] as $error)
                        <li>Baris {{ $error['baris'] }}: {{ $error['pesan'] }}</li>
                    @endforeach
                </ul>
            @endif
        </section>
    @endif
</x-filament-panels::page>

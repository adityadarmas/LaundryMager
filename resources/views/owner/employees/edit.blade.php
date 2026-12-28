<x-app-layout>
    <x-slot name="header">
        <h1 class="text-xl font-black text-knoll-charcoal">Edit Karyawan: {{ $employee->name }}</h1>
    </x-slot>

    <div class="mx-auto max-w-3xl px-6 py-8">
        <div class="knoll-card p-6">
            <form method="POST" action="{{ route('owner.employees.update', $employee) }}">
                @method('PUT')
                @include('owner.employees._form', ['employee' => $employee, 'assignment' => $assignment])
            </form>
        </div>
    </div>
</x-app-layout>

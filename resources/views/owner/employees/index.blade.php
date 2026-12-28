<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <p class="text-xs font-bold text-knoll-ink">Owner · Manajemen karyawan</p>
                <h1 class="mt-0.5 text-2xl font-black text-knoll-charcoal">Daftar Karyawan &amp; Kurir Cabang</h1>
            </div>
            <a href="{{ route('owner.employees.create') }}" class="knoll-btn-primary text-xs">Tambah Karyawan</a>
        </div>
    </x-slot>

    <div class="mx-auto max-w-[1280px] px-6 py-8">
        @if (session('success'))
            <div class="mb-5 rounded-xl border border-knoll-charcoal/20 bg-knoll-mint p-4 text-sm font-bold text-knoll-charcoal" role="status">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-800" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <div class="knoll-card overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-knoll-charcoal/15 bg-knoll-lavender/50 text-xs font-bold text-knoll-charcoal">
                    <tr>
                        <th class="p-4">Nama &amp; Email</th>
                        <th class="p-4">Telepon</th>
                        <th class="p-4">Peran</th>
                        <th class="p-4">Cabang</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-knoll-charcoal/10">
                    @forelse ($employees as $employee)
                        @php $assignment = $employee->branchRoles->first(); @endphp
                        <tr>
                            <td class="p-4">
                                <p class="font-bold text-knoll-charcoal">{{ $employee->name }}</p>
                                <p class="font-mono text-xs text-knoll-ink">{{ $employee->email }}</p>
                            </td>
                            <td class="p-4 font-mono text-xs text-knoll-ink">{{ $employee->phone ?? '-' }}</td>
                            <td class="p-4">
                                <span class="rounded-lg border border-knoll-charcoal/20 bg-knoll-blue/50 px-2.5 py-1 text-xs font-bold text-knoll-charcoal">
                                    {{ $assignment?->role?->display_name ?? '-' }}
                                </span>
                            </td>
                            <td class="p-4 text-xs font-bold text-knoll-charcoal">{{ $assignment?->branch?->name ?? '-' }}</td>
                            <td class="p-4">
                                @if ($employee->is_active)
                                    <span class="rounded-lg border border-knoll-charcoal/20 bg-knoll-mint px-2.5 py-1 text-xs font-bold text-knoll-charcoal">Aktif</span>
                                @else
                                    <span class="rounded-lg border border-knoll-charcoal/20 bg-knoll-blush-soft px-2.5 py-1 text-xs font-bold text-knoll-ink">Nonaktif</span>
                                @endif
                            </td>
                            <td class="p-4">
                                <div class="flex items-center gap-3">
                                    <a href="{{ route('owner.employees.edit', $employee) }}" class="text-xs font-bold text-knoll-charcoal underline underline-offset-4">Edit</a>
                                    <form method="POST" action="{{ route('owner.employees.destroy', $employee) }}" onsubmit="return confirm('Hapus karyawan ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-red-700 hover:underline">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-sm text-knoll-ink">
                                Belum ada karyawan terdaftar. Klik "Tambah Karyawan" untuk menambahkan Admin Cabang, Kurir, atau Kasir.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $employees->links() }}
        </div>
    </div>
</x-app-layout>

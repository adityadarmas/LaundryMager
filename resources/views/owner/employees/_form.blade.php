@csrf

<div class="space-y-4">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label for="name" class="knoll-label">Nama Lengkap *</label>
            <input id="name" name="name" type="text" required value="{{ old('name', $employee->name ?? '') }}" class="knoll-input">
            @error('name')
                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="knoll-label">Email Login *</label>
            <input id="email" name="email" type="email" required value="{{ old('email', $employee->email ?? '') }}" class="knoll-input">
            @error('email')
                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label for="phone" class="knoll-label">No. Telepon / WhatsApp</label>
            <input id="phone" name="phone" type="text" value="{{ old('phone', $employee->phone ?? '') }}" placeholder="08xxxxxxxxxx" class="knoll-input font-mono">
            @error('phone')
                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="knoll-label">
                Kata Sandi {{ isset($employee) ? '(kosongkan jika tidak diganti)' : '*' }}
            </label>
            <input id="password" name="password" type="password" {{ isset($employee) ? '' : 'required' }} minlength="8" class="knoll-input">
            @error('password')
                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label for="branch_id" class="knoll-label">Penempatan Cabang *</label>
            <select id="branch_id" name="branch_id" required class="knoll-input">
                <option value="">Pilih cabang...</option>
                @foreach ($branches as $branch)
                    <option value="{{ $branch->id }}" @selected((string) old('branch_id', $assignment->branch_id ?? '') === (string) $branch->id)>
                        {{ $branch->name }} ({{ $branch->code }})
                    </option>
                @endforeach
            </select>
            @error('branch_id')
                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="role_name" class="knoll-label">Peran (Role) *</label>
            <select id="role_name" name="role_name" required class="knoll-input">
                @foreach ($roles as $role)
                    <option value="{{ $role->name }}" @selected(old('role_name', $assignment?->role?->name ?? 'kurir') === $role->name)>
                        {{ $role->display_name }}
                    </option>
                @endforeach
            </select>
            @error('role_name')
                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="pt-1">
        <label class="inline-flex min-h-[44px] items-center gap-2.5 text-sm font-bold text-knoll-charcoal">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $employee->is_active ?? true)) class="h-4 w-4 rounded border-knoll-charcoal/40 text-knoll-charcoal focus:ring-knoll-blue">
            Akun aktif (dapat menerima tugas dan login)
        </label>
    </div>

    <div class="flex justify-end gap-3 pt-4">
        <a href="{{ route('owner.employees.index') }}" class="knoll-btn-secondary bg-white">Batal</a>
        <button type="submit" class="knoll-btn-primary">Simpan Karyawan</button>
    </div>
</div>

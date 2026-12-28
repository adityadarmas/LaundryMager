@csrf

<div class="space-y-4">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label for="branch_code" class="knoll-label">Kode Cabang *</label>
            <input id="branch_code" type="text" name="code" value="{{ old('code', $branch->code ?? '') }}" placeholder="OUT-01" class="knoll-input font-mono uppercase" required>
            @error('code')
                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="branch_phone" class="knoll-label">Nomor Telepon</label>
            <input id="branch_phone" type="text" name="phone" value="{{ old('phone', $branch->phone ?? '') }}" placeholder="08xxxxxxxxxx" class="knoll-input font-mono">
            @error('phone')
                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="branch_name" class="knoll-label">Nama Cabang *</label>
        <input id="branch_name" type="text" name="name" value="{{ old('name', $branch->name ?? '') }}" placeholder="Contoh: Laundry Mager Soekarno Hatta" class="knoll-input" required>
        @error('name')
            <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="branch_address" class="knoll-label">Alamat *</label>
        <textarea id="branch_address" name="address" rows="3" class="knoll-input" required>{{ old('address', $branch->address ?? '') }}</textarea>
        @error('address')
            <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label for="branch_latitude" class="knoll-label">Latitude</label>
            <input id="branch_latitude" type="number" step="any" name="latitude" value="{{ old('latitude', $branch->latitude ?? '') }}" placeholder="-7.96662" class="knoll-input font-mono">
            @error('latitude')
                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="branch_longitude" class="knoll-label">Longitude</label>
            <input id="branch_longitude" type="number" step="any" name="longitude" value="{{ old('longitude', $branch->longitude ?? '') }}" placeholder="112.63263" class="knoll-input font-mono">
            @error('longitude')
                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="pt-1">
        <label for="branch_is_active" class="inline-flex min-h-[44px] items-center gap-2.5 text-sm font-bold text-knoll-charcoal">
            <input id="branch_is_active" type="checkbox" name="is_active" value="1" @checked(old('is_active', $branch->is_active ?? true)) class="h-4 w-4 rounded border-knoll-charcoal/40 text-knoll-charcoal focus:ring-2 focus:ring-knoll-blue">
            Cabang aktif (tampil di peta dan menerima pesanan)
        </label>
    </div>

    <div class="flex justify-end gap-3 pt-4">
        <a href="{{ route('branches.index') }}" class="knoll-btn-secondary bg-white">Batal</a>
        <button type="submit" class="knoll-btn-primary">Simpan Cabang</button>
    </div>
</div>

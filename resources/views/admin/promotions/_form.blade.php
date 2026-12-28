@csrf

<div class="space-y-4">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div>
            <label for="code" class="knoll-label">Kode Promo *</label>
            <input id="code" name="code" type="text" required value="{{ old('code', $promotion->code ?? '') }}" placeholder="MAGERBARU20" class="knoll-input font-mono uppercase">
            @error('code')
                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="title" class="knoll-label">Judul Promo *</label>
            <input id="title" name="title" type="text" required value="{{ old('title', $promotion->title ?? '') }}" placeholder="Potongan 20% Order Pertama" class="knoll-input">
            @error('title')
                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <label for="description" class="knoll-label">Deskripsi *</label>
        <textarea id="description" name="description" rows="3" required class="knoll-input">{{ old('description', $promotion->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div>
            <label for="discount_type" class="knoll-label">Jenis Potongan *</label>
            <select id="discount_type" name="discount_type" class="knoll-input">
                <option value="percentage" @selected(old('discount_type', $promotion->discount_type ?? 'percentage') === 'percentage')>Persentase (%)</option>
                <option value="fixed" @selected(old('discount_type', $promotion->discount_type ?? '') === 'fixed')>Nominal (Rp)</option>
                <option value="free_delivery" @selected(old('discount_type', $promotion->discount_type ?? '') === 'free_delivery')>Gratis Ongkir</option>
            </select>
        </div>

        <div>
            <label for="discount_value" class="knoll-label">Nilai Diskon *</label>
            <input id="discount_value" name="discount_value" type="number" step="0.01" min="0" required value="{{ old('discount_value', $promotion->discount_value ?? 0) }}" class="knoll-input font-mono">
            @error('discount_value')
                <p class="mt-1 text-xs font-bold text-red-700">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="applies_to" class="knoll-label">Berlaku Untuk *</label>
            <select id="applies_to" name="applies_to" class="knoll-input">
                <option value="all" @selected(old('applies_to', $promotion->applies_to ?? 'all') === 'all')>Semua Layanan</option>
                <option value="baju" @selected(old('applies_to', $promotion->applies_to ?? '') === 'baju')>Cuci Baju</option>
                <option value="karpet" @selected(old('applies_to', $promotion->applies_to ?? '') === 'karpet')>Cuci Karpet</option>
                <option value="ongkir" @selected(old('applies_to', $promotion->applies_to ?? '') === 'ongkir')>Jemput Antar</option>
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div>
            <label for="min_order_amount" class="knoll-label">Minimum Order (Rp)</label>
            <input id="min_order_amount" name="min_order_amount" type="number" step="1000" min="0" value="{{ old('min_order_amount', $promotion->min_order_amount ?? 0) }}" class="knoll-input font-mono">
        </div>

        <div>
            <label for="valid_until" class="knoll-label">Berlaku Sampai</label>
            <input id="valid_until" name="valid_until" type="date" value="{{ old('valid_until', isset($promotion) && $promotion->valid_until ? $promotion->valid_until->format('Y-m-d') : '') }}" class="knoll-input font-mono">
        </div>

        <div>
            <label for="sort_order" class="knoll-label">Urutan Tampil</label>
            <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $promotion->sort_order ?? 1) }}" class="knoll-input font-mono">
        </div>
    </div>

    <div class="pt-1">
        <label class="inline-flex min-h-[44px] items-center gap-2.5 text-sm font-bold text-knoll-charcoal">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $promotion->is_active ?? true)) class="h-4 w-4 rounded border-knoll-charcoal/40 text-knoll-charcoal focus:ring-knoll-blue">
            Aktifkan promo ini di landing page
        </label>
    </div>

    <div class="flex justify-end gap-3 pt-4">
        <a href="{{ route('admin.promotions.index') }}" class="knoll-btn-secondary bg-white">Batal</a>
        <button type="submit" class="knoll-btn-primary">Simpan Promo</button>
    </div>
</div>

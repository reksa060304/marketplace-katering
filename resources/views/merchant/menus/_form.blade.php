@csrf
<div>
    <label class="label" for="name">Nama menu</label>
    <input class="input" id="name" name="name" value="{{ old('name', $menu->name) }}" required>
</div>
<div>
    <label class="label" for="food_type">Jenis makanan (contoh: Nasi Box, Prasmanan)</label>
    <input class="input" id="food_type" name="food_type" value="{{ old('food_type', $menu->food_type) }}" required>
</div>
<div>
    <label class="label" for="description">Deskripsi</label>
    <textarea class="input" id="description" name="description" rows="4" required>{{ old('description', $menu->description) }}</textarea>
</div>
<div>
    <label class="label" for="price">Harga per porsi (Rp)</label>
    <input class="input" type="number" id="price" name="price" min="1000" value="{{ old('price', $menu->price ? (int) $menu->price : '') }}" required>
</div>
<div>
    <label class="label" for="photo">Foto (jpg, png, webp, maksimal 2 MB)</label>
    @if ($menu->photo)
        <img src="{{ asset('storage/'.$menu->photo) }}" alt="{{ $menu->name }}" class="mb-2 h-24 rounded">
    @endif
    <div class="flex flex-wrap items-center gap-3">
    <label for="photo" class="btn-outline cursor-pointer">Pilih Foto</label>
    <span id="photo-name" class="text-sm text-gray-500">Belum ada file dipilih</span>
</div>
<input class="sr-only" type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp"
    onchange="const f = this.files[0]; document.getElementById('photo-name').textContent = f ? f.name + ' (' + (f.size / 1048576).toFixed(1) + ' MB)' : 'Belum ada file dipilih'">
</div>
<button class="btn">Simpan</button>

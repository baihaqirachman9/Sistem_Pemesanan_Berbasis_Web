<div class="col-md-6">
    <label class="form-label">Nama Kategori</label>
    <input class="form-control" name="name" value="{{ old('name', $category?->name) }}" required>
</div>
<div class="col-md-6">
    <label class="form-label">Slug</label>
    <input class="form-control" name="slug" value="{{ old('slug', $category?->slug) }}">
</div>
<div class="col-12">
    <label class="form-label">Deskripsi</label>
    <textarea class="form-control" name="description" rows="4">{{ old('description', $category?->description) }}</textarea>
</div>
<div class="col-12">
    <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $category?->is_active ?? true))>
        <label class="form-check-label" for="is_active">Aktif</label>
    </div>
</div>

<div class="col-md-6">
    <label class="form-label">Nama Produk</label>
    <input class="form-control" name="name" value="{{ old('name', $product?->name) }}" required>
</div>
<div class="col-md-6">
    <label class="form-label">Kategori</label>
    <select class="form-select" name="category_id" required>
        <option value="">Pilih kategori</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" @selected((int) old('category_id', $product?->category_id) === $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
</div>
<div class="col-md-4">
    <label class="form-label">Harga</label>
    <input class="form-control" type="number" name="price" min="0" step="500" value="{{ old('price', $product?->price) }}" required>
</div>
<div class="col-md-4">
    <label class="form-label">Stok</label>
    <input class="form-control" type="number" name="stock" min="0" value="{{ old('stock', $product?->stock ?? 0) }}" required>
</div>
<div class="col-md-4">
    <label class="form-label">Slug</label>
    <input class="form-control" name="slug" value="{{ old('slug', $product?->slug) }}">
</div>
<div class="col-12">
    <label class="form-label">Deskripsi</label>
    <textarea class="form-control" name="description" rows="4">{{ old('description', $product?->description) }}</textarea>
</div>
<div class="col-md-8">
    <label class="form-label">Gambar Produk</label>
    <input class="form-control"
       type="file"
       id="imageInput"
       name="image"
       accept=".jpg,.jpeg,.png,image/jpeg,image/png">
    <input type="hidden"
       name="cropped_image"
       id="cropped_image">
    <div class="mt-3">
    <img id="cropPreview"
         style="max-width:100%; display:none;">
    </div>
</div>
<div class="col-md-4 d-flex align-items-end">
    <div class="form-check form-switch">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $product?->is_active ?? true))>
        <label class="form-check-label" for="is_active">Aktif</label>
    </div>
</div>
@if($product?->image_path)
    <div class="col-12"><img class="form-preview" src="{{ $product->imageUrl() }}" alt="{{ $product->name }}"></div>
@endif

@push('scripts')
<script>
let cropper;

document.getElementById('imageInput')
.addEventListener('change', function(e){

    const file = e.target.files[0];

    if(!file) return;

    const reader = new FileReader();

    reader.onload = function(event){

        const image = document.getElementById('cropPreview');

        image.src = event.target.result;
        image.style.display = 'block';

        if(cropper){
            cropper.destroy();
        }

        cropper = new Cropper(image,{
            aspectRatio: 4/3,
            viewMode: 1,
            dragMode: 'move',
            autoCropArea: 1,
            movable: true,
            zoomable: true,
            scalable: true,
            rotatable: false
        });
    };

    reader.readAsDataURL(file);
});

const productForm = document.getElementById('productForm');

if (productForm) {
    productForm.addEventListener('submit', function(){

    if(!cropper) return;

    const canvas = cropper.getCroppedCanvas({
        width: 800,
        height: 600
    });

    document.getElementById('cropped_image').value =
        canvas.toDataURL('image/jpeg');
});
}
</script>
@endpush

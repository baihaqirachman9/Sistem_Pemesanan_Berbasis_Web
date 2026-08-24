@extends('layouts.dashboard')

@section('title', 'Edit Produk')
@section('page_title', 'Edit Produk')

@section('content')
<div class="panel">
<form id="productForm"
      method="POST"
      action="{{ route('owner.products.update', $product) }}"
      enctype="multipart/form-data"
      class="row g-3">
        @csrf
        @method('PUT')
        @include('owner.products.form', ['product' => $product])
        <div class="col-12"><button class="btn btn-orange" type="submit" data-loading="Menyimpan..."><i data-lucide="save"></i> Update</button></div>
    </form>
    @push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.2/cropper.min.js"></script>
    <script>
    let cropper = null;

    const imageInput = document.getElementById('imageInput');
    const cropPreview = document.getElementById('cropPreview');
    const croppedImage = document.getElementById('cropped_image');
    const productForm = document.getElementById('productForm');

    if (imageInput && cropPreview && croppedImage && productForm) {
        imageInput.addEventListener('change', function (e) {
            const file = e.target.files[0];

            if (!file) return;

            const reader = new FileReader();

            reader.onload = function (event) {
                cropPreview.src = event.target.result;
                cropPreview.style.display = 'block';

                if (cropper) {
                    cropper.destroy();
                }

                cropper = new Cropper(cropPreview, {
                    aspectRatio: 4 / 3,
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

        productForm.addEventListener('submit', function () {
            if (!cropper) return;

            const canvas = cropper.getCroppedCanvas({
                width: 800,
                height: 600
            });

            croppedImage.value = canvas.toDataURL('image/jpeg', 0.9);
        });
    }
    </script>
    @endpush
</div>
@endsection

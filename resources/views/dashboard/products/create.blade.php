@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2>Add New Product</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Price</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Old Price</label>
            <input type="number" step="0.01" name="old_price" class="form-control">
        </div>

        <div class="mb-3">
            <label>Description</label>
            <textarea name="description" class="form-control"></textarea>
        </div>

        <div class="mb-3">
            <label>Category</label>
            <select name="category_id" class="form-control">
                <option value="">-- اختر تصنيف --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Main Image</label>
            <input type="file" name="main_image" class="form-control" id="main_image">
        </div>

        <!-- معاينة الصورة قبل الرفع -->
      <div class="mb-3">
    <label for="image" class="form-label">Product Image</label>
    <input type="file" name="image" id="image" class="form-control" onchange="previewImage(event)">
    <img id="imagePreview"
         src="{{ isset($product) && $product->image ? asset('storage/' . $product->image) : '#' }}"
         alt="Image Preview"
         style="{{ isset($product) && $product->image ? '' : 'display:none;' }} max-width:200px; margin-top:10px;">
</div>

<!-- Flags -->
<div class="form-check">
    <input type="checkbox" name="is_new" class="form-check-input"
        value="1" {{ old('is_new', $product->is_new ?? false) ? 'checked' : '' }}>
    <label class="form-check-label">New</label>
</div>

<div class="form-check">
    <input type="checkbox" name="is_bestseller" class="form-check-input"
        value="1" {{ old('is_bestseller', $product->is_bestseller ?? false) ? 'checked' : '' }}>
    <label class="form-check-label">Bestseller</label>
</div>

<div class="form-check">
    <input type="checkbox" name="is_featured" class="form-check-input"
        value="1" {{ old('is_featured', $product->is_featured ?? false) ? 'checked' : '' }}>
    <label class="form-check-label">Featured</label>
</div>

<script>
function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
        const output = document.getElementById('imagePreview');
        output.src = reader.result;
        output.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
}
</script>


        <button class="btn btn-dark mt-3">Save Product</button>
    </form>
</div>

<!-- سكربت معاينة الصورة -->
<script>
document.getElementById('main_image').addEventListener('change', function(event){
    const [file] = event.target.files;
    if(file){
        const preview = document.getElementById('imagePreview');
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    }
});
</script>
@endsection

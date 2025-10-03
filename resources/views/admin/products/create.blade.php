@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4">📦 إضافة منتج جديد</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>❌ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <!-- اسم المنتج -->
        <div class="mb-3">
            <label for="name" class="form-label">اسم المنتج</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
        </div>

        <!-- السعر -->
        <div class="mb-3">
            <label for="price" class="form-label">السعر</label>
            <input type="number" step="0.01" name="price" id="price" class="form-control" value="{{ old('price') }}" required>
        </div>

        <!-- السعر القديم -->
        <div class="mb-3">
            <label for="old_price" class="form-label">السعر القديم</label>
            <input type="number" step="0.01" name="old_price" id="old_price" class="form-control" value="{{ old('old_price') }}">
        </div>

        <!-- الوصف -->
        <div class="mb-3">
            <label for="description" class="form-label">الوصف</label>
            <textarea name="description" id="description" class="form-control">{{ old('description') }}</textarea>
        </div>

        <!-- التصنيف -->
        <div class="mb-3">
            <label for="category_id" class="form-label">التصنيف</label>
            <select name="category_id" id="category_id" class="form-select">
                <option value="">-- اختر التصنيف --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <!-- الصورة الرئيسية -->
        <div class="mb-3">
            <label for="main_image" class="form-label">الصورة الرئيسية</label>
            <input type="file" name="main_image" id="main_image" class="form-control" onchange="previewMainImage(event)">
            <img id="mainImagePreview" src="#" alt="Main Image Preview"
                 style="display:none; max-width:200px; margin-top:10px; border:1px solid #ccc; border-radius:8px;">
        </div>

        <!-- صور إضافية -->
        <div class="mb-3">
            <label for="images" class="form-label">صور إضافية</label>
            <input type="file" name="images[]" id="images" class="form-control" multiple onchange="previewImages(event)">
            <div id="imagesPreview" class="d-flex flex-wrap mt-2" style="gap:10px;"></div>
        </div>

        <!-- الألوان -->
        <div class="mb-3">
            <label for="colors" class="form-label">الألوان المتاحة</label>
            <select name="colors[]" id="colors" class="form-select" multiple>
                @php
                    $oldColors = old('colors', []);
                @endphp
                @foreach(['Black','White','Silver','Blue','Red','Green','Gold'] as $color)
                    <option value="{{ $color }}" {{ in_array($color, $oldColors) ? 'selected' : '' }}>{{ $color }}</option>
                @endforeach
            </select>
            <small class="text-muted">اضغط CTRL أو CMD لتحديد عدة ألوان</small>
        </div>

        <!-- السعات -->
        <div class="mb-3">
            <label for="capacity" class="form-label">السعات المتاحة</label>
            <select name="capacities[]" id="capacity" class="form-select" multiple>
                @php
                    $oldCapacities = old('capacities', []);
                @endphp
                @foreach(['128GB','256GB','512GB','1TB','2TB'] as $cap)
                    <option value="{{ $cap }}" {{ in_array($cap, $oldCapacities) ? 'selected' : '' }}>{{ $cap }}</option>
                @endforeach
            </select>
            <small class="text-muted">اضغط CTRL أو CMD لتحديد عدة سعات</small>
        </div>

        <!-- الخصائص -->
        <div class="form-check mb-1">
            <input type="checkbox" name="is_new" class="form-check-input" id="is_new" {{ old('is_new') ? 'checked' : '' }}>
            <label for="is_new" class="form-check-label">جديد</label>
        </div>

        <div class="form-check mb-1">
            <input type="checkbox" name="is_bestseller" class="form-check-input" id="is_bestseller" {{ old('is_bestseller') ? 'checked' : '' }}>
            <label for="is_bestseller" class="form-check-label">الأكثر مبيعاً</label>
        </div>

        <div class="form-check mb-3">
            <input type="checkbox" name="is_featured" class="form-check-input" id="is_featured" {{ old('is_featured') ? 'checked' : '' }}>
            <label for="is_featured" class="form-check-label">مميز</label>
        </div>

        <button class="btn btn-dark">💾 حفظ المنتج</button>
    </form>
</div>

<!-- Scripts للمعاينة -->
<script>
function previewMainImage(event) {
    const [file] = event.target.files;
    if(file){
        const preview = document.getElementById('mainImagePreview');
        preview.src = URL.createObjectURL(file);
        preview.style.display = 'block';
    }
}

function previewImages(event) {
    const files = event.target.files;
    const previewContainer = document.getElementById('imagesPreview');
    previewContainer.innerHTML = "";
    Array.from(files).forEach(file => {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.style.maxWidth = '120px';
        img.style.height = '120px';
        img.style.objectFit = 'cover';
        img.style.border = '1px solid #ccc';
        img.style.borderRadius = '8px';
        previewContainer.appendChild(img);
    });
}
</script>
@endsection

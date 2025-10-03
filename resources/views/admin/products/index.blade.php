@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4">📦 قائمة المنتجات</h1>

    <a href="{{ route('admin.products.create') }}" class="btn btn-success mb-3">
        <i class="fas fa-plus-circle me-1"></i> إضافة منتج جديد
    </a>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light text-center">
                <tr>
                    <th>#</th>
                    <th>اسم المنتج</th>
                    <th>التصنيف</th>
                    <th>السعر</th>
                    <th>الحالة</th>
                    <th>الصور</th>
                    <th>الألوان</th>
                    <th>السعات</th>
                    <th>العمليات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td class="text-center">{{ $product->id }}</td>
                    <td>{{ $product->name }}</td>

                    <!-- التصنيف -->
                    <td class="text-center">
                        @if($product->category)
                            <span class="badge bg-info text-dark">{{ $product->category->name }}</span>
                        @else
                            <span class="text-muted">بدون تصنيف</span>
                        @endif
                    </td>

                    <!-- السعر -->
                    <td class="text-center">
                        <strong>{{ number_format($product->price, 2) }} EGP</strong>
                        @if($product->old_price)
                            <br><small class="text-muted"><s>{{ number_format($product->old_price, 2) }}</s></small>
                        @endif
                    </td>

                    <!-- الحالة -->
                    <td class="text-center">
                        @if($product->is_new)
                            <span class="badge bg-success">🆕 New</span>
                        @else
                            <span class="badge bg-secondary">قديمة</span>
                        @endif
                    </td>

                    <!-- الصور -->
                    <td>
                        @php
                            $images = $product->images ? json_decode($product->images, true) : [];
                        @endphp

                        @if(count($images) > 0)
                            <div class="d-flex flex-wrap gap-2">
                                @foreach($images as $img)
                                    <img src="{{ asset('storage/'.$img) }}" width="60" height="60" class="rounded border" style="object-fit:cover;">
                                @endforeach
                            </div>
                        @elseif($product->main_image)
                            <img src="{{ asset('storage/'.$product->main_image) }}" width="80" class="rounded border">
                        @else
                            <span class="text-muted">لا توجد صور</span>
                        @endif
                    </td>

                    <!-- الألوان -->
                    <td>
                        @php
                            $colors = $product->colors ? json_decode($product->colors, true) : [];
                        @endphp
                        @if(count($colors) > 0)
                            <div class="d-flex flex-wrap gap-1">
                                @foreach($colors as $color)
                                    <span class="d-inline-block rounded-circle border"
                                          style="width:20px; height:20px; background:{{ $color }};"
                                          title="{{ $color }}"></span>
                                @endforeach
                            </div>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>

                    <!-- السعات -->
                    <td>
                        @php
                            $capacities = $product->capacities ? json_decode($product->capacities, true) : [];
                        @endphp
                        @if(count($capacities) > 0)
                            @foreach($capacities as $cap)
                                <span class="badge bg-dark">{{ $cap }}</span>
                            @endforeach
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>

                    <!-- العمليات -->
                    <td class="text-center">
                        <a href="{{ route('admin.products.edit', $product->id) }}" class="btn btn-primary btn-sm mb-1">
                            <i class="fas fa-edit"></i> تعديل
                        </a>
                        <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('هل أنت متأكد من الحذف؟');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> حذف
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="text-center text-muted">🚫 لا توجد منتجات حالياً</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

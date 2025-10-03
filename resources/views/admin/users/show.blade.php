@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">تفاصيل المستخدم</h2>

    <div class="card shadow-sm p-4">
        <p><strong>الاسم:</strong> {{ $user->name }}</p>
        <p><strong>البريد الإلكتروني:</strong> {{ $user->email }}</p>
        <p><strong>الدور:</strong> {{ $user->is_admin ? 'مدير' : 'مستخدم عادي' }}</p>
        <p><strong>تاريخ الإنشاء:</strong> {{ $user->created_at->format('Y-m-d H:i') }}</p>
    </div>

    <div class="mt-3">
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">⬅ رجوع للقائمة</a>
        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary">✏ تعديل</a>
    </div>
</div>
@endsection

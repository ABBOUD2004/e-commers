@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">📍 عناويني</h2>

    @if($addresses->isEmpty())
        <div class="alert alert-warning text-center">لا توجد عناوين محفوظة.</div>
    @else
        <div class="list-group">
            @foreach($addresses as $address)
                <div class="list-group-item">
                    <h5>{{ $address->title ?? 'عنوان' }}</h5>
                    <p>
                        {{ $address->street }},
                        {{ $address->city }},
                        {{ $address->zip }}
                    </p>
                    <p><strong>📞</strong> {{ $address->phone }}</p>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection

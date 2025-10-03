@extends('layouts.app')

@section('content')
<div class="container my-5">

    {{-- خطوات الشيك اوت --}}
    <div class="d-flex justify-content-center mb-4">
        <div class="text-center mx-3 fw-bold">
            <span class="text-dark">Step 1</span><br> Address
        </div>
        <div class="text-center mx-3 text-muted">
            <span>Step 2</span><br> Shipping
        </div>
        <div class="text-center mx-3 text-muted">
            <span>Step 3</span><br> Payment
        </div>
    </div>

    {{-- العناوين --}}
    <div class="addresses mx-auto" style="max-width:600px;">
        @foreach($addresses as $address)
            <div class="card mb-3">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <input type="radio" name="address_id" value="{{ $address->id }}"
                               @if($loop->first) checked @endif>
                        <strong>{{ $address->title }}</strong>
                        <span class="badge bg-secondary ms-2">{{ strtoupper($address->type) }}</span>
                        <p class="mb-0">{{ $address->street }}</p>
                        <p class="mb-0 text-muted">{{ $address->phone }}</p>
                    </div>
                   <div class="d-flex gap-2">
                        <a href="{{ route('addresses.edit', $address->id) }}" class="btn btn-sm btn-outline-primary">✎</a>
                        <form action="{{ route('addresses.destroy', $address->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">✕</button>
                        </form>
                    </div>

                </div>
            </div>
        @endforeach

        <div class="text-center my-3">
            <a href="{{ route('addresses.create') }}" class="btn btn-outline-dark">+ Add New Address</a>
        </div>

        {{-- أزرار التحكم --}}
     <form action="{{ route('checkout.address.store') }}" method="POST">
    @csrf
    <input type="hidden" name="selected_address_id" value="{{ $addresses->first()->id ?? '' }}" id="selected_address">
    <div class="d-flex justify-content-between">
        <a href="{{ route('cart.index') }}" class="btn btn-outline-dark">Back</a>
        <button type="submit" class="btn btn-dark">Next</button>
    </div>
</form>

<script>
    const radios = document.querySelectorAll('input[name="address_id"]');
    const hiddenInput = document.getElementById('selected_address');

    radios.forEach(radio => {
        radio.addEventListener('change', function() {
            hiddenInput.value = this.value;
        });
    });
</script>

    </div>
</div>
@endsection

<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function index()
    {
        $addresses = auth()->user()->addresses;
        return view('addresses.index', compact('addresses'));
    }

    public function create()
    {
        return view('addresses.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'  => 'required|string|max:255',
            'type'   => 'required|string|max:50',
            'street' => 'required|string|max:255',
            'city'   => 'required|string|max:100',
            'zip'    => 'nullable|string|max:20',
            'phone'  => 'required|string|max:20',
        ]);

        auth()->user()->addresses()->create($request->all());

        return redirect()->route('checkout.address')
            ->with('success', 'تم إضافة العنوان بنجاح');
    }

    public function edit(Address $address)
    {
        $this->authorize('update', $address);
        return view('addresses.edit', compact('address'));
    }

    public function update(Request $request, Address $address)
    {
        $this->authorize('update', $address);

        $request->validate([
            'title'  => 'required|string|max:255',
            'type'   => 'required|string|max:50',
            'street' => 'required|string|max:255',
            'city'   => 'required|string|max:100',
            'zip'    => 'nullable|string|max:20',
            'phone'  => 'required|string|max:20',
        ]);

        $address->update($request->all());

        return redirect()->route('checkout.address')
            ->with('success', 'Address updated successfully!');
    }

    public function destroy(Address $address)
    {
        $this->authorize('delete', $address);
        $address->delete();

        return back()->with('success', 'Address deleted successfully!');
    }
    
}

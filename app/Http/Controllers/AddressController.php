<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // 🔴 Line 15: Iske liye 'resources/views/addresses/index.blade.php' file hona zaroori hai
        $addresses = Auth::user()->addresses;
        return view('addresses.index', compact('addresses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // 🔴 Iske liye 'resources/views/addresses/create.blade.php' file hona zaroori hai
        $view = view()->exists('addresses.create') ? 'addresses.create' : 'address.create';
        return view($view);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'phone'    => 'required|string|max:15',
            'address'  => 'required|string',
            'city'     => 'required|string|max:100',
            'state'    => 'required|string|max:100',
            'pincode'  => 'required|string|max:10',
            'type'     => 'required|string',
        ]);

        $data['user_id'] = Auth::id();
        Address::create($data);

        return redirect()->route('addresses.index')->with('success', 'Address Added Successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return redirect()->route('addresses.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Security Check: Sirf wahi user edit kar sake jiska address hai
        $address = Address::where('user_id', Auth::id())->findOrFail($id);

        // 🔴 Iske liye 'resources/views/addresses/edit.blade.php' file hona zaroori hai
        return view('addresses.edit', compact('address'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $address = Address::where('user_id', Auth::id())->findOrFail($id);

        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'phone'    => 'required|string|max:15',
            'address'  => 'required|string',
            'city'     => 'required|string|max:100',
            'state'    => 'required|string|max:100',
            'pincode'  => 'required|string|max:10',
            'type'     => 'required|string',
        ]);

        $address->update($data);

        return redirect()->route('addresses.index')->with('success', 'Address Updated Successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Security Check: Sirf wahi user delete kar sake jiska address hai
        $address = Address::where('user_id', Auth::id())->findOrFail($id);
        $address->delete();

        return back()->with('success', 'Address Deleted Successfully!');
    }

    /**
     * Set the default address for the user.
     */
    public function setDefault(string $id)
    {
        // Pehle user ke saare addresses ko non-default (0) karo
        Auth::user()->addresses()->update(['is_default' => 0]);

        // Fir is specific address ko default (1) karo
        Address::where('user_id', Auth::id())->findOrFail($id)->update(['is_default' => 1]);

        return back()->with('success', 'Default address updated!');
    }
}

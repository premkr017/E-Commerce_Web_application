<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AddressController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
<?php namespace App\Http\Controllers;
use Illuminate\Http\Request; use App\Models\Address; use Illuminate\Support\Facades\Auth;

class AddressController extends Controller
{
    public function index(){ $addresses = Auth::user()->addresses; return view('address.index', compact('addresses')); }
    public function create(){ return view('address.create'); }
    public function store(Request $request){
        $data = $request->validate(['name'=>'required','phone'=>'required','address'=>'required','city'=>'required','state'=>'required','pincode'=>'required','type'=>'required']);
        $data['user_id'] = Auth::id(); Address::create($data);
        return redirect()->route('addresses.index')->with('success','Address Added');
    }
    public function destroy($id){ Address::find($id)->delete(); return back()->with('success','Deleted'); }
    public function setDefault($id){ Auth::user()->addresses()->update(['is_default'=>0]); Address::find($id)->update(['is_default'=>1]); return back(); }
}

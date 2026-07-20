<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $request->user()->fill($request->validated());

        if ($request->user()->isDirty('email')) {
            $request->user()->email_verified_at = null;
        }

        $request->user()->save();

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}

<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request; use Illuminate\Support\Facades\Auth; use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit(){ return view('profile.edit'); }

    public function update(Request $request){
        $user = Auth::user();
        $request->validate(['name'=>'required','phone'=>'nullable','photo'=>'nullable|image|max:2048']);

        if($request->hasFile('photo')){
            $path = $request->file('photo')->store('profile','public');
            $user->photo = $path;
        }
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->save();
        return back()->with('success','Profile Updated');
    }

    public function updatePassword(Request $request){
        $request->validate(['current_password'=>'required','password'=>'required|confirmed|min:8']);
        if(!Hash::check($request->current_password, Auth::user()->password)){
            return back()->with('error','Current password galat hai');
        }
        Auth::user()->update(['password'=>Hash::make($request->password)]);
        return back()->with('success','Password Changed');
    }
}

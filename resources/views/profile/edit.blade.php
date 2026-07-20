@extends('layouts.app') @section('content')
<div class="container mx-auto p-8">
<h2>Manage Profile</h2>
<form method="POST" action="{{route('profile.update')}}" enctype="multipart/form-data"> @csrf
<img src="{{asset('storage/'.Auth::user()->photo)}}" class="w-20 h-20 rounded-full">
<input type="file" name="photo">
<input name="name" value="{{Auth::user()->name}}">
<input name="phone" value="{{Auth::user()->phone}}">
<button>Save</button>
</form>

<h2 class="mt-8">Change Password</h2>
<form method="POST" action="{{route('profile.password')}}"> @csrf
<input type="password" name="current_password" placeholder="Current">
<input type="password" name="password" placeholder="New">
<input type="password" name="password_confirmation" placeholder="Confirm">
<button>Change</button>
</form>
</div> @endsection
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

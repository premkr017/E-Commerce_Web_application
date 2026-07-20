@extends('layouts.app') @section('content')
<div class="container mx-auto p-8">
<a href="{{route('addresses.create')}}" class="bg-blue-500 text-white p-2">+ Add Address</a>
@foreach($addresses as $a)
<div class="border p-4 mt-4">
{{$a->name}} - {{$a->phone}} <br> {{$a->address}}, {{$a->city}}
@if($a->is_default) <span>Default</span> @else <a href="{{route('address.default',$a->id)}}">Set Default</a> @endif
<form method="POST" action="{{route('addresses.destroy',$a->id)}}"> @csrf @method('DELETE') <button>Delete</button></form>
</div> @endforeach
</div> @endsection

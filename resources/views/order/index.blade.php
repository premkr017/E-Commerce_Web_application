@extends('layouts.app') @section('content')
<div class="container mx-auto p-8">
<h2>Order History</h2>
<table class="w-full">
@foreach($orders as $o)
<tr><td>#{{$o->order_id}}</td><td>₹{{$o->total}}</td><td>{{$o->status}}</td></tr>
@endforeach
</table>
</div> @endsection

@extends('layouts.app') @section('content')
<div class="container mx-auto p-8">
<h2>My Reviews</h2>
@foreach($reviews as $r) <p>⭐{{$r->rating}} - {{$r->comment}}</p> @endforeach
</div> @endsection

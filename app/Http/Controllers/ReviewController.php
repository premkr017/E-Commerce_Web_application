<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReviewController extends Controller
{
    //
}
<?php namespace App\Http\Controllers;
use Illuminate\Http\Request; use App\Models\Review; use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function index(){ $reviews = Auth::user()->reviews()->with('product')->get(); return view('review.index', compact('reviews')); }
    public function store(Request $request){ $request->validate(['product_id'=>'required','rating'=>'required']); $request['user_id']=Auth::id(); Review::create($request->all()); return back()->with('success','Review Submitted'); }
}

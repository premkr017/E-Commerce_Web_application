# TODO - Cart Page Fixes ✅

## Step 1: Fix `resources/views/cart/index.blade.php` ✅
- [x] Removed duplicate `<x-app-layout>` wrapper, now using only `@extends('layouts.app')`
- [x] Fixed `@section` / `@endsection` structure
- [x] Removed the second placeholder block at bottom
- [x] Moved "Proceed to Checkout" button inside the main content area styled as proper link
- [x] Added quantity +/- buttons, SVG icons, discount badge, hover effects
- [x] Better empty cart state with shopping cart SVG icon
- [x] Proper responsive grid layout

## Step 2: Fix `resources/views/layouts/app.blade.php` ✅
- [x] Removed stray `@auth`/`@endauth` code that was hanging outside `</html>` tag


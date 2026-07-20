# Fix CheckoutController.php ParseError - TODO

## ✅ Step 1: Clean CheckoutController.php — DONE
- [x] Single `<?php` tag, one namespace, one clean class
- [x] Methods: `index()`, `placeOrder()`, `applyCoupon()`, `success()`, `createOrder()`, `verifyPayment()`

## ✅ Step 2: Clean RazorpayController.php — DONE
- [x] Removed extra `<?php` and nested class definitions

## ✅ Step 3: Fix routes/web.php duplicate route conflicts — DONE
- [x] Removed duplicate `checkout.index` route
- [x] Removed duplicate `api.create.order`, `api.verify.payment`, `checkout.place` routes
- [x] All Razorpay API routes now point to CheckoutController (which has both payment and checkout logic)

## ✅ Step 4: Fix checkout blade files "Undefined variable $slot" error — DONE
- [x] Converted `checkout/index.blade.php` from `@extends('layouts.app')` to `<x-app-layout>` component format
- [x] Converted `checkout/success.blade.php` from `@extends('layouts.app')` to `<x-app-layout>` component format


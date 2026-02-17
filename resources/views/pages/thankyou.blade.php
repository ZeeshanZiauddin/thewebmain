@extends('components.layouts.app')
@section('content')


    <div class="min-h-screen flex items-center justify-center">
        <div class="text-center">
            <h1 class="text-3xl font-bold mb-4">Thank You {{ session('customer_name') }}!</h1>
            <p>Your inquiry has been submitted successfully.</p>
            <a href="/" class="mt-4 inline-block text-blue-600">Back to Home</a>
        </div>
    </div>
@endsection
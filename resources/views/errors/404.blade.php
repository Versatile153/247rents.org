{{-- resources/views/errors/404.blade.php --}}
@extends('layouts.app') {{-- optional layout --}}
@section('title', 'Page Not Found')

@section('content')
<div class="text-center mt-20">
    <h1 class="text-4xl font-bold text-red-600">404 - Page Not Found</h1>
    <p class="text-gray-600 mt-4">Oops! The page you’re looking for doesn’t exist or was moved.</p>
    
</div>
@endsection

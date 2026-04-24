@extends('layouts.app')

@section('content')
<div class="flex flex-col items-center justify-center min-h-screen bg-gray-100">

    <div class="bg-pink-200 text-black rounded-xl shadow-lg p-8 max-w-sm w-full text-center">
        <h1 class="text-2xl font-bold mb-2">Lannie Mae B. Castillo</h1>
        <p>Bachelor of Science in Information Technology Major in Networking</p>
    </div>

    <a href="{{ route('login') }}" 
       class="mt-4 bg-gray-300 text-gray-800 px-4 py-2 rounded hover:bg-gray-400 transition text-center">
        Back
    </a>
</div>
@endsection

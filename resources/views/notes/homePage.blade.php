@extends('layouts.app')

@section('content')
<div class="max-w-md mx-auto mt-20">
    <div class="bg-white shadow-lg rounded-lg p-6 text-center">
        <h1 class="text-3xl font-bold mb-2">Vince Maunes</h1>
        <p class="text-gray-600 mb-6">BSInfoTech 3-A</p>

        <a 
            href="{{ route('notes.index') }}" 
            class="inline-block bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 transition"
        >
            Go to Notes
        </a>
    </div>
</div>
@endsection

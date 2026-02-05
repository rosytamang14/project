@extends('layouts.app')

@section('content')
<div class="container mx-12 p-4">
    <h1 class="text-3xl font-bold mb-4">Food Details</h1>

    <div class="border p-4 rounded shadow-sm">
        <h2 class="text-2xl font-semibold mb-2">{{ $food->name }}</h2>
        <p class="mb-2"><strong>Address:</strong> {{ $food->address ?? 'N/A' }}</p>
        <p class="text-gray-500 text-sm">Created at: {{ $food->created_at->format('d M Y, H:i') }}</p>
    </div>

    <div class="mt-4 flex gap-2">
        <a href="{{ route('foods.edit', $food->id) }}"
           class="bg-blue-500 hover:bg-blue-600 text-white rounded px-4 py-2">
            Edit
        </a>
        <a href="{{ route('foods.index') }}"
           class="bg-gray-500 hover:bg-gray-600 text-white rounded px-4 py-2">
            Back to List
        </a>
    </div>
</div>
@endsection


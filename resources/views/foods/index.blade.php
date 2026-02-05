


@extends('layouts.app')

@section('content')
<div class="container mx-12 p-4">
    <h1 class="text-3xl font-bold mb-4">Foods List</h1>

    <div class="mb-4">
        <a href="{{ route('foods.create') }}" class="bg-yellow-500 hover:bg-yellow-600 text-white rounded px-4 py-2">
            Add New Food
        </a>
    </div>

    @foreach ($foods as $food)
        <div class="border p-4 my-2 rounded shadow-sm">
            <h2 class="text-xl font-bold">{{ $food->name }}</h2>
            <p>Address: {{ $food->address ?? 'N/A' }}</p>

            <div class="mt-2 flex gap-2">
                <a href="{{ route('foods.edit', $food->id) }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white rounded px-4 py-2">
                    Edit
                </a>

                <form action="{{ route('foods.destroy', $food->id) }}" method="POST"
                      onsubmit="return confirm('Are you sure you want to delete this food?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 hover:bg-red-600 text-white rounded px-4 py-2">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection

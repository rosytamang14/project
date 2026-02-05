

@extends('layouts.app')

@section('content')
<div class="container mx-12 p-4">
    <h1 class="text-3xl font-bold mb-4">Edit Food</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 mb-4 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('foods.update', $food->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-4">
            <label for="name" class="block font-semibold mb-1">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name', $food->name) }}"
                   class="border rounded p-2 w-full">
        </div>
        <div class="mb-4">
            <label for="address" class="block font-semibold mb-1">Address</label>
            <textarea id="address" name="address" class="border rounded p-2 w-full">{{ old('address', $food->address) }}</textarea>
        </div>
        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white rounded px-4 py-2">
            Update
        </button>
    </form>
</div>
@endsection

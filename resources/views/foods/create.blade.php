
@extends('layouts.app')

@section('content')
<div class="container mx-12 p-4">
    <h1 class="text-2xl font-bold mb-4">Create Food</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 mb-4 rounded">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>- {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('foods.store') }}" method="POST">
        @csrf
        <div class="mb-4">
            <label for="name" class="block font-semibold mb-1">Name</label>
            <input type="text" id="name" name="name" class="border rounded p-2 w-full" value="{{ old('name') }}">
        </div>
        <div class="mb-4">
            <label for="address" class="block font-semibold mb-1">Address</label>
            <textarea id="address" name="address" class="border rounded p-2 w-full">{{ old('address') }}</textarea>
        </div>
        <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white rounded px-4 py-2">
            Create
        </button>
    </form>
</div>
@endsection

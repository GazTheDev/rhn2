@extends('admin.layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Edit Badge: {{ $badge->name }}</h1>
    
    <div class="bg-white shadow-md rounded-lg p-6">
        <form action="{{ route('admin.badges.update', $badge) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.badges._form', ['badge' => $badge])
            
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded">
                Update Badge
            </button>
        </form>
    </div>
</div>
@endsection
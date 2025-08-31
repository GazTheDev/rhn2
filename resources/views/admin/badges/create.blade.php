@extends('admin.layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold mb-6">Create New Badge</h1>
    
    <div class="bg-white shadow-md rounded-lg p-6">
        <form action="{{ route('admin.badges.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.badges._form')
            
            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white font-bold py-2 px-4 rounded">
                Create Badge
            </button>
        </form>
    </div>
</div>
@endsection
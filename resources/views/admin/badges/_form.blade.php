<div class="mb-4">
    <label for="name" class="block text-gray-700 text-sm font-bold mb-2">Badge Name</label>
    <input type="text" name="name" id="name" value="{{ old('name', $badge->name ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
    @error('name')
        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="cost" class="block text-gray-700 text-sm font-bold mb-2">Cost (Points)</label>
    <input type="number" name="cost" id="cost" value="{{ old('cost', $badge->cost ?? '') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
    @error('cost')
        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="image" class="block text-gray-700 text-sm font-bold mb-2">Badge Image</label>
    <input type="file" name="image" id="image" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
    @error('image')
        <p class="text-red-500 text-xs italic mt-1">{{ $message }}</p>
    @enderror
</div>

@if (isset($badge) && $badge->image_path)
    <div class="mb-4">
        <p class="text-sm font-bold">Current Image:</p>
        <img src="{{ asset('storage/' . $badge->image_path) }}" alt="{{ $badge->name }}" class="h-16 w-16 mt-2">
    </div>
@endif
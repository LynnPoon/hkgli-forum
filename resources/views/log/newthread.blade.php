<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    
    {{-- version 1 --}}
    <div class="container mx-auto px-4 py-6 flex">
        <div class="w-full">
                <h2 class="text-2xl font-bold mb-4">My Thread</h2>

                <div class="bg-white shadow-md rounded-lg p-6 mb-4">
                    <h3 class="text-xl font-bold mb-4">New Thread</h3>
                    <form method="POST">
                        @csrf
                        <div class="mb-4">
                            <label for="thread" class="block text-gray-700">Title</label>
                            <input type="text" id="thread" name="thread" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" value="{{ old('thread') }}" required>
                        </div>
                        <div class="mb-4">
                            <label for="category" class="block text-gray-700">Category</label>
                            <select id="category" name="category_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                <option value="0" disabled selected>Select a category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="prose">
                            <label for="post" class="block text-gray-700">Content</label>
                            @if ($errors->any())
                              <div class="text-red-500">
                                  {{ $errors->first('post') }}
                              </div>
                            @endif
                            <textarea id="post" name="post" class="border rounded py-2 px-3 w-full" rows="10" required></textarea>
                        </div>
                        <div class="flex justify-end mt-4">
                            <x-add-button url="{{ route('dashboard') }}">
                                Publish
                            </x-add-button>
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

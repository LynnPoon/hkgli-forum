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
                    <h3 class="text-xl font-bold mb-4">Edit Thread</h3>
                    <form method="POST" action="{{ route('editthread', $hkgliforum->id)}}">
                        @csrf
                        @method('PUT')
                        <div class="mb-4">
                            <label for="thread" class="block text-gray-700">Title</label>
                            <input type="text" id="thread" name="thread" value="{{$hkgliforum->thread}}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        </div>
                        <div class="mb-4">
                            <label for="category" class="block text-gray-700">Category</label>
                            <select id="category" name="category_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                <option value="0" disabled selected>Select a category</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" {{$hkgliforum->category_Id==$category->id? "selected":""}}>{{ $category->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="prose">
                            <label for="post" class="block text-gray-700">Content</label>
                            <textarea id="post" name="post" class="border rounded py-2 px-3 w-full" rows="10" required>{!!$hkgliforum->post!!}</textarea>
                        </div>
                        <div class="flex justify-end mt-4">
                            <x-update-button url="{{ route('dashboard') }}">
                                Update
                            </x-update-button>
                        </div>
                        
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>

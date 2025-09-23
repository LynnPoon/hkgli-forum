<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>HKGLI Forum - Post Details</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">


    <!-- Styles -->
    <style>
        /* Additional styles if needed */
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased">

    <nav class="bg-gradient-to-r from-blue-500 to-indigo-500 shadow-md">
        <div class="container mx-auto px-4 py-4 flex justify-between items-center">
            <div class="shrink-0 flex items-center">
                <a class="text-xl font-bold text-white hover:text-gray-300" href="/">
                    <x-application-logo class="block h-9 w-auto fill-current text-white" />
                </a>
                <a class="text-xl font-bold text-white hover:text-gray-300 ml-3" href="/">
                    HKGLI Forum
                </a>
            </div>
            <div>
                <a class="text-white hover:text-gray-300 hover:text-gray-900 px-4" href="{{ route('login') }}">Login</a>
                <a class="text-white hover:text-gray-300 hover:text-gray-900 px-4" href="{{ route('register') }}">Register</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-6 flex">
        <div class="w-full lg:3/4 mx-auto">
            <h2 class="text-2xl font-bold mb-4">Thread</h2>
            <div class="bg-white shadow-md rounded-lg p-6 mb-4">
                <h2 class="text-2xl font-bold mb-4">{{ $hkgliforum->thread }}</h2>
                <p class="text-gray-500 text-sm">Posted by {{ $hkgliforum->user->name }} on {{ $hkgliforum->created_at->format('M d, Y \a\t h:i A') }}</p>
                <div class="prose">
                    {!! $hkgliforum->post !!}
                </div>
                <div>
                    <x-like-button url="{{ route('thread', $hkgliforum->id) }}">
                        {{$hkgliforum->votes}}
                    </x-like-button>
                    
                    <x-dislike-button url="{{ route('thread', $hkgliforum->id) }}">
                        {{$hkgliforum->downs}}
                    </x-dislike-button>
                    
                </div>
                <a href="/" class="text-blue-500 hover:underline">Back to HKGLI Forum</a>
            </div>
        </div>

        <div class="w-full ml-6 px-4 py-12">
            <x-log-button class="text-2xl text-bold" url="{{ route('login') }}">
                Login to Comment
            </x-log-button>
            <div class="bg-white shadow-md rounded-lg p-6 mb-4">
                <h3 class="text-xl font-bold mb-4">Comments</h3>

                @foreach ($comments as $comment)
                    <div class="border-t border-gray-200 pt-4 mt-4">
                        <p class="text-gray-700">{!! $comment->comment !!}</p>
                            <x-like-button url="{{ route('thread', $hkgliforum->id) }}">
                                {{$comment->votes}}
                            </x-like-button>
                            <x-dislike-button url="{{ route('thread', $hkgliforum->id) }}">
                                {{$comment->downs}}
                            </x-dislike-button>
                        <p class="text-gray-500 text-sm">Posted by {{ $comment->user->name }} on {{ $comment->created_at->format('M d, Y \a\t h:i A') }}</p>
                    </div>
                @endforeach

            </div>
        </div>

    </div>

</body>
</html>
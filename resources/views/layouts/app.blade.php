<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        {{-- <title>{{ config('app.name', 'Laravel') }}</title> --}}
        <title>HKGLI - My Posts</title>

        <!-- Favicon -->
        <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">


        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">


        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script src="https://cdn.tiny.cloud/1/1x7q7i20lzza5md67q8b368pvy70x01qe0jtigkuti9k8h14/tinymce/7/tinymce.min.js" referrerpolicy="origin"></script>
        <script>
            tinymce.init({
                selector: 'textarea#post, textarea#comment' ,  // Change this value according to your HTML
                plugins: 'lists link image preview',
                toolbar: 'undo redo | formatselect | bold italic | alignleft aligncenter alignright | bullist numlist outdent indent | link image | preview'
            });
        </script>
    </head>
    <body class="font-sans antialiased bg-gray-100">
        <div class="bg-gradient-to-r from-blue-500 to-indigo-500 shadow-md">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                
            @endisset
        </div>
            

        <div class="bg-gray-100 font-sans antialiased">
            <!-- Page Content -->
            <main class="container mx-auto px-4 py-6 flex">
                {{ $slot }}
            </main>
        </div>
    </body>
</html>

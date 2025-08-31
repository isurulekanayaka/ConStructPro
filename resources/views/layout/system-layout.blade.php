<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
</head>

<body>
    <div class="w-full min-h-screen h-full flex">
        @include('components.sidebar')
        <div class="w-[80%]">
            @include('components.navbar')
            <div class="p-4">
                 @yield('system-layout')
            </div>
        </div>
    </div>
</body>

</html>

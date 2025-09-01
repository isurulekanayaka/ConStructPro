<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite('resources/css/app.css')
</head>

<body>
    <div class="w-full h-full flex">
        @include('components.sidebar')
        <div class="w-[80%] container ml-[20%]">
            @include('components.navbar')
            <div class="p-4 overflow-y-auto">
                 @yield('system-layout')
            </div>
        </div>
    </div>
</body>

</html>

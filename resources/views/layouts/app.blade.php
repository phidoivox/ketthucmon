<!DOCTYPE html>
<html lang="vi">

<head>
    @include('layouts.partials.head')
</head>

<body class="bg-premium-cream text-premium-text min-h-screen flex flex-col">
    @include('layouts.partials.header')

    <main class="flex-grow">
        @yield('content')
    </main>

    @include('layouts.partials.footer')

    @include('layouts.partials.scripts')
</body>
</html>

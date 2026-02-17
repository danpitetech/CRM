<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title> @yield('title') </title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/x-icon" href="">
    <link rel="shortcut icon" type="image/png" href=""/>
    {{-- link include --}}
    @include('backend.partials.links.css')

    @yield('subcss')

</head>

<body>

        @include('backend.partials.sidebar')

        @include('backend.partials.header')

        <main class="nxl-container">
            <div class="nxl-content">

                @yield('maincontent')

            </div>

            @include('backend.partials.footer')
            
        </main>
        @include('backend.partials.theme')


    {{-- js link includes --}}
    @include('backend.partials.links.js')

    @yield('subjs')
</body>

</html>

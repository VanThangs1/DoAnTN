<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('assets/css/user_reset.css')}}">
    <link rel="stylesheet" href="{{asset('assets/css/user_style.css')}}">
    @yield('style')
    <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" integrity="sha512-z3gLpd7yknf1YoNbCzqRKc4qyor8gaKU1qmn+CShxbuBusANI9QpRohGBreCFkKxLhei6S9CQXFEbbKuqLg0DA==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <title>{{$page_title ?? 'Shoe Shop'}}</title>
</head>
<body>
    @include('partials.user.load-modal')
    <div class="main">
        @include('partials.user.header')
        @include('partials.user.nav-bar')
        <div class="content layout-center">
            <div class="container">
                @include('partials.user.sidebar')
                @yield('main')
            </div>
        </div>
        @include('partials.user.footer')
        @include('partials.user.chatbox')
    </div>
    <script src="{{asset('assets/js/user-function.js')}}"></script>
    <script src="{{asset('assets/js/user-slider.js')}}"></script>
    @yield('scripts')
    @stack('scripts')
</body>
</html>
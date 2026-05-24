<!DOCTYPE html>
<html lang="{{ str_replace( '_' , '-', app()->getLocale()) }}" dir="{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
        <title> @yield('title', __('messages.title'))</title>
    </head>
    <body>
        <nav>
            @include('layout.navbar')
        </nav>

        <div class="bg-body-tertiary">
            <div class="container">
                    @yield('content')
            </div>
        </div>
    </body>
</html>
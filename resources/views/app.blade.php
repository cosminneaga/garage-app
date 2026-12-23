<html data-theme="{{ Auth::check() ? Auth::user()->settings->theme : 'light' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        @routes
        @viteReactRefresh
        @vite("resources/js/app.jsx")
        @inertiaHead
    </head>
    <body>
        @inertia
    </body>
</html>

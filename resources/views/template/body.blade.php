    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <title>Document</title>
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
            integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA=="
            crossorigin="anonymous" referrerpolicy="no-referrer" />

        @livewireStyles
    </head>

    <body class="w-screen h-screen bg-[#FFF7DD] font-sans" x-data="{ modal: false, newnote: { 'Title': 'a' } }">

        <header class="bg-[#80A1BA] w-full h-18">
            <h1 class="text-4xl font-bold">Not-Task</h1>
        </header>

        @yield('main')

    </body>

    </html>

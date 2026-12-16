<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MyBlog</title>
<<<<<<< HEAD
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
=======
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/trix@2.0.8/dist/trix.css">
    <script type="text/javascript" src="https://unpkg.com/trix@2.0.8/dist/trix.umd.min.js"></script>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    <style>
        trix-toolbar .trix-button-group {
            border: 1px solid gainsboro;
        }
        trix-editor {
            min-height: 16rem;
            max-height: 32rem;
            border: 1px solid gainsboro;
        }
        .box {
            border: 1px solid gainsboro;
            border-radius: 10px;
        }
    </style>
>>>>>>> origin/Fedelis
</head>
<body>
    @include('common.header')
    <div class="my-3" style="padding: 2%;">
    @yield('content')
    </div>
</body>
</html>
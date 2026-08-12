<!doctype html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Homepage</title>
    @vite('resources/css/app.css')
</head>

<body>

    <x-navbar />
    {{$slot}}

    @vite('resources/js/app.js')
</body>

</html>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0" />
    <title>{{ config('app.name') }} - Super Dynamic Portfolio</title>
    <meta name="description" content="AMIGEMASH Portfolio - Modern web development showcase with Laravel 11, Vue 3, Inertia.js, and Tailwind CSS v4">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
  </head>
  <body class="font-sans antialiased">
    @inertia
  </body>
</html>
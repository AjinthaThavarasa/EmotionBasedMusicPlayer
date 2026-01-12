<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Bootstrap + Tailwind</title>
    
    <!-- Vite CSS & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container mt-5">
        <h1 class="text-primary">Bootstrap 5 + Tailwind CSS Working!</h1>
        
        <!-- Example Bootstrap button -->
        <button class="btn btn-success">Bootstrap Button</button>

        <!-- Example Tailwind button -->
        <button class="bg-blue-500 text-white px-4 py-2 rounded mt-2">Tailwind Button</button>
    </div>
</body>
</html>

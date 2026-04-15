<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    @vite('resources/css/app.css')
    <title>Dashboard Admin</title>
</head>
<body class="bg-background font-sans text-black flex h-screen overflow-hidden">
    @include('layouts.sidebar')
    <div class="flex-1 flex flex-col h-screen overflow-hidden bg-background">
        
        <header class="p-8 border-b-4 border-black shrink-0 bg-background z-10">
            <h2 class="text-4xl font-black italic uppercase mb-6 tracking-tight">
                Dashboard Admin
            </h2>
            
        </header>
        
        <main class="flex-1 overflow-y-auto">

        </main>

    </div>
</body>
</html>
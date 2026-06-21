<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Computer Parts</title>
    <link rel="stylesheet" href="{{ asset('pc_parts.css') }}">
    <link rel="stylesheet" href="{{ asset('header.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

@include('customer.header')

<main class="pc-parts-page">
    <div class="pc-parts-card">
        <h1>COMPUTER PARTS</h1>
        <div class="pc-parts-divider"></div>
        <nav class="pc-parts-links" aria-label="Computer parts categories">
            <a href="{{ route('shop', ['category' => 'System Unit / Processor']) }}">System Unit / Processor</a>
            <a href="{{ route('shop', ['category' => 'Motherboard']) }}">Motherboard</a>
            <a href="{{ route('shop', ['category' => 'Memory / RAM']) }}">Memory / RAM</a>
            <a href="{{ route('shop', ['category' => 'Graphics Card / GPU']) }}">Graphics Card / GPU</a>
            <a href="{{ route('shop', ['category' => 'PC Case / Chassis']) }}">PC Case / Chassis</a>
            <a href="{{ route('shop', ['category' => 'Cooling System']) }}">Cooling System</a>
            <a href="{{ route('shop', ['category' => 'Power Supply Unit (PSU)']) }}">Power Supply Unit (PSU)</a>
            <a href="{{ route('shop', ['category' => 'Storage / Hard Disk']) }}">Storage / Hard Disk</a>
        </nav>
    </div>
</main>

</body>
</html>

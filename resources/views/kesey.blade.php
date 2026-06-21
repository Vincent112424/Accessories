<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>
    <link rel="stylesheet" href="{{ asset('kesey.css') }}">
    <link rel="stylesheet" href="{{ asset('header.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
@include('customer.header')

<!-- Home Page Content -->
<div class="home-section">
    <h1>Welcome to Our Store!</h1>
    <p><b>CompuTech.</b></p>
</div>

<section class="about-us">
    <h2>About Us</h2>
    <p>
        &nbsp;&nbsp;&nbsp;&nbsp; Welcome to <strong>CompuTech</strong> – your trusted partner for high-quality computer parts and accessories. 
        We are dedicated to providing users with durable, affordable, and reliable products to keep your PC running smoothly.
        From essential components to stylish peripherals, we have everything you need to upgrade and optimize your setup.
    </p>
    <p>

        &nbsp;&nbsp;&nbsp;&nbsp; At CompuTech, we value performance, reliability, and customer satisfaction. Our goal is to make every user’s 
        experience hassle-free by offering a wide selection of computer parts and accessories, easy online shopping, and fast delivery. 
        Whether you’re a casual user or a hardcore enthusiast, we’ve got the right components for you.
    </p>
</section>

</body>
</html>

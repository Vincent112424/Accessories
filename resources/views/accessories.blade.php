<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>accissories page</title>
    <link rel="stylesheet" href="{{ asset('accissories.css') }}">
    <link rel="stylesheet" href="{{ asset('header.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<!----------------------------------------HOME PAGE-------------------------------------------------------->
<body>

@include('customer.header')
<div class="shop-header">
    <p>List of accissories</p>
    <div class="search-bar">
        <input type="text" placeholder="Search...">
        <button>Search</button>
    </div>
</div>

<!---------------------------------------------SHOP--------------------------------------------------->

    <div class="menu" id="Menu">
        
        <div class="menu_box">
            <div class="menu_card">

                <div class="menu_image">
                    <img src="{{ asset('swingarm.jpg') }}">
                </div>

                <div class="small_card">
                    <i class="fa-solid fa-heart"></i>
                </div>

                <div class="menu_info">
                    <h2>JRP Swing Arm</h2>
                    <p>
                         JRP SWING ARM FOR RAIDER 150 CARB / FI, NON SLOTTED PROTOTYPE +2 
                    </p>
                    <div class="menu_icon">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>    
                        <i class="fa-solid fa-star-half-stroke"></i>
                    </div>
                </div>

            </div> 
            
            <div class="menu_card">

                <div class="menu_image">
                    <img src="{{ asset('brake.jpg') }}">
                </div>

                <div class="small_card">
                    <i class="fa-solid fa-heart"></i>
                </div>

                <div class="menu_info">
                    <h2> RCB Brake Master</h2>
                    <p>
                        RCB S1 Forged, Master & Clutch Pump (14mm) Universal
                    </p>
                    <div class="menu_icon">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i>
                    </div>
                </div>

            </div> 

            <div class="menu_card">

                <div class="menu_image">
                    <img src="{{ asset('caliper.jpg') }}">
                </div>

                <div class="small_card">
                    <i class="fa-solid fa-heart"></i>
                </div>

                <div class="menu_info">
                    <h2>Brembo Caliper</h2>
                    <p>
                        BREMBO 4POT CALIPER WITH BRACKET for WAVE, SNIPER, RS, RAIDER
                    </p>
                    <div class="menu_icon">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i>
                    </div>
                </div>

            </div> 

            <div class="menu_card">

                <div class="menu_image">
                    <img src="{{ asset('handlebar.jpg') }}">
                </div>

                <div class="small_card">
                    <i class="fa-solid fa-heart"></i>
                </div>

                <div class="menu_info">
                    <h2>NUI handle bar</h2>
                    <p>
                        NUI Alloy naked handle bar raider 150 carb / r150 fi / xrm / rs 125 / rs 150
                    </p>
                    <div class="menu_icon">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i>
                    </div>
                </div>

            </div> 

            <div class="menu_card">

                <div class="menu_image">
                    <img src="{{ asset('mags.jpg') }}">
                </div>

                <div class="small_card">
                    <i class="fa-solid fa-heart"></i>
                </div>

                <div class="menu_info">
                    <h2>MUTAKIN Mags</h2>
                    <p>
                        MUTAKIN Mags Curved 5 Spoke Front and Rear Drum 1.4x1.4x17---24T
                    </p>
                    <div class="menu_icon">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i>
                    </div>
                </div>

            </div> 

            <div class="menu_card">

                <div class="menu_image">
                    <img src="{{ asset('shock.jpg') }}">
                </div>

                <div class="small_card">
                    <i class="fa-solid fa-heart"></i>
                </div>

                <div class="menu_info">
                    <h2>MUTAKIN Shock</h2>
                    <p>
                        MUTAKIN Rear Shock Absorber For XRM/ SMASH/ RS 280mm 315MM 330MM
                    </p>
                    <div class="menu_icon">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i>
                    </div>
                </div>

            </div> 

            <div class="menu_card">

                <div class="menu_image">
                    <img src="{{ asset('block.jpg') }}">
                </div>

                <div class="small_card">
                    <i class="fa-solid fa-heart"></i>
                </div>

                <div class="menu_info">
                    <h2>Cylinder block set</h2>
                    <p>
                        Cylinder block set/Borekit/Bore set (Casting Piston)Pitsbike Racing Parts
                    </p>
                    <div class="menu_icon">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i>
                    </div>
                </div>

            </div> 

            <div class="menu_card">

                <div class="menu_image">
                    <img src="{{ asset('rimset.png') }}">
                </div>

                <div class="small_card">
                    <i class="fa-solid fa-heart"></i>
                </div>

                <div class="menu_info">
                    <h2>Super Drag Rim</h2>
                    <p>
                        Super Drag Rim (SDR) 1.2 and 1.4 x 17 Alloy Rim Black Alloy Rim 
                    </p>
                    <div class="menu_icon">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i>
                    </div>
                </div>

            </div> 

            <div class="menu_card">

                <div class="menu_image">
                    <img src="{{ asset('switch.jpg') }}">
                </div>

                <div class="small_card">
                    <i class="fa-solid fa-heart"></i>
                </div>

                <div class="menu_info">
                    <h2>Domino Switch</h2>
                    <p>
                        Domino Switch Handle Switch Universal For Motorcycle
                    </p>
                    <div class="menu_icon">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i>
                    </div>
                </div>

            </div> <div class="menu_card">

                <div class="menu_image">
                    <img src="{{ asset('chain.jpg') }}">
                </div>

                <div class="small_card">
                    <i class="fa-solid fa-heart"></i>
                </div>

                <div class="menu_info">
                    <h2>Chain set</h2>
                    <p>
                        Motorcycle Chains for sale - Motorcycle Sprockets 
                    </p>
                    <div class="menu_icon">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i>
                    </div>
                </div>

            </div> 

            <div class="menu_card">

                <div class="menu_image">
                    <img src="{{ asset('decals.png') }}">
                </div>

                <div class="small_card">
                    <i class="fa-solid fa-heart"></i>
                </div>

                <div class="menu_info">
                    <h2>Sticker Decals</h2>
                    <p>
                        Xrm 125 Sticker Design Black And Red / Houston Astros Sticker Decal
                    </p>
                    <div class="menu_icon">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i>
                    </div>
                </div>

            </div> 

            <div class="menu_card">

                <div class="menu_image">
                    <img src="{{ asset('pipe.jpg') }}">
                </div>

                <div class="small_card">
                    <i class="fa-solid fa-heart"></i>
                </div>

                <div class="menu_info">
                    <h2>APIDO Power Pipe</h2>
                    <p>
                        (SET)-APIDO PIPE SET ORIGINAL V3 DESIGN HIGH 
                    </p>
                    <div class="menu_icon">
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star"></i>
                        <i class="fa-solid fa-star-half-stroke"></i>
                    </div>
                    
                </div>

            </div> 
           
            
        </div>

    </div>

    
</body>
</html>

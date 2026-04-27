<?php
include 'homepage.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./fa4/css/font-awesome.css">
    <link rel="stylesheet" href="homepage.css" />
    <title>Just Do Coffee | Coffee Shop</title>
    <style>
        .hero{
            height: 100vh;
            background-image: url(images/bground.png);
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #f8f3e9;
            padding: 1rem;
            transition: all 0.5s ease;
        }
        
        .hero h1,
        .hero p {
            background: rgba(117, 83, 72, 0.7); /* semi-transparent brown */
            color: #fff;
            padding: 0.8rem 1rem;
            border-radius: 10px;
            display: inline-block;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        }
        .features h2::after {
            content: '';
            position: absolute;
            width: 50px;
            height: 3px;
            background-color: #8d6e63;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
        }

        footer > div {
        display: flex;
        justify-content: flex-end;
        gap: 1rem; /* space between icons */
        margin-bottom: 0.5rem;
        }
        
        footer .fa {
        color: #fff;
        font-size: 2em;
        transition: color 0.3s, transform 0.3s;
        }


        footer .fa:hover {
        color: #b57643;
        transform: scale(1.3); /* Makes icon bigger on hover */
        }

       @media (max-width: 700px) {
    .footer-contacts {
        font-size: 0.95em !important;
    }
    footer > div,
    footer > .footer-flex {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 1rem !important;
    }
    footer > div > div,
    .footer-contacts {
        width: 100% !important;
    }
    footer p {
        text-align: center !important;
        width: 100% !important;
        margin: 0.5em 0 0.2em 0 !important;
        display: block !important;
    }
    footer > div {
        padding: 0.5em 0 !important;
        align-items: center !important;
    }
    /* Center the social media icons on mobile */
    footer > div > div:last-child {
        justify-content: center !important;
        width: 100% !important;
        display: flex !important;
    }
    footer .fa {
        font-size: 1.5em !important;
    }
}
        

    </style>
</head>
<body>
    <!--Homepage-->
    <div id="homepage">
        <section class="hero">
            <h1>Welcome to Just Do Coffee
            </h1>
            <p>
            Experience the perfect blend of quality coffee and cozy atmosphere.
            Join us for a cup of happiness!
            </p>
        </section>

        <!--Features-->
        <section class="features">
            <h2>Why Choose Us</h2>
            <div class="feature-cards">
            <div class="feature-card">
                <div class="feature-img" style="background-image: url(images/prem.jpg); width: 100%; height: 150px; background-size: cover; background-repeat: no-repeat; background-position: center;"></div>
                <h3>Premium Coffee</h3>
                <p>
                We source the finest beans from around the world to create our
                signature blends.
                </p>
            </div>
            <div class="feature-card">
                <div class="feature-img" style="background-image: url(images/cozy.jpg); width: 100%; height: 150px; background-size: cover; background-repeat: no-repeat; background-position: center;" ></div>
                <h3>Cozy Atmosphere</h3>
                <p>
                Our shop provides the perfect environment to relax, work, or catch
                up with friends.
                </p>
            </div>
            <div class="feature-card">
                <div class="feature-img" style="background-image: url(images/fast.png); width: 100%; height: 150px; background-size: cover; background-repeat: no-repeat; background-position: center;"></div>
                <h3>Fast Delivery</h3>
                <p>
                Can't come to us? We'll bring the coffee to you with our quick
                delivery service.
                </p>
            </div>
            </div>
        </section>

        <footer>

        

    <div style="display: flex; justify-content: space-between; align-items: center; gap: 2rem; width: 100%;">
       <div class="footer-contacts" style="color: #fff; font-size: 1em; display: flex; flex-direction: column; gap: 0.2em;">
    <span>Contact: 0969-378-6231 | <a href="https://facebook.com/jamesparagas" target="_blank" style="color: #fff; text-decoration: underline;">Jahames Paragas</a></span>
    <span>Contact: 0902-345-4589 | <a href="https://facebook.com/dustincruz" target="_blank" style="color: #fff; text-decoration: underline;">Dustin Anya Cruz</a></span>
    <span>Contact: 0912-875-6789 | <a href="https://facebook.com/cristinejoyreyes" target="_blank" style="color: #fff; text-decoration: underline;">Cristine Joy Reyes</a></span>
</div>

<p>
    &copy; 2023 <a href="https://facebook.com/justdocoffee" target="_blank" style="color: #fff; text-decoration: underline;">Just Do Coffee</a> | Coffee Shop
</p>

        <div style="display: flex; gap: 2rem;">
            <a href="https://instagram.com" target="_blank"><i class="a fa fa-fw">&#xf16d</i></a>
            <a href="https://facebook.com" target="_blank"><i class="a fa fa-fw">&#xf09a</i></a>
            <a href="https://twitter.com" target="_blank"><i class="a fa fa-fw">&#xf099</i></a>
            <a href="https://youtube.com" target="_blank"><i class="a fa fa-fw">&#xf167</i></a>
        </div>
    </div>
    
</footer>
</body>
</html>
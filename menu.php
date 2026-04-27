<?php
include 'homepage.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./fa4/css/font-awesome.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"/>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://kit.fontawesome.com/f4fd743038.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="menu.css">
    <title>Document</title>
    <style>
        #signup-popup {
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: rgba(0, 0, 0, 0.6);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .popup-content {
        background: #fff8f0;
        border-radius: 10px;
        padding: 30px 40px;
        text-align: center;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        color: #5a3e36;
        font-size: 1.2rem;
        max-width: 320px;
        }

        .popup-content p {
        margin-bottom: 20px;
        }

        .popup-content button {
        background-color: #a85c4e;
        color: white;
        border: none;
        border-radius: 6px;
        padding: 10px 25px;
        cursor: pointer;
        font-weight: bold;
        transition: background-color 0.3s ease;
        }

        .popup-content button:hover {
        background-color: #6a3a2a;
        }
        /* Coffee items */
        .coffee-items {
        display: flex;
        flex-wrap: wrap;
        gap: 2rem;
        justify-content: center;
        }

        .coffee-item {
        background-color: #ffffff;
        border-radius: 15px;
        padding: 1.5rem;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        width: 280px;
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        height: 400px;
        }

        .coffee-item:hover {
        transform: translateY(-8px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .coffee-img {
        width: 100%;
        height: 180px;
        background-color: #e0f5c5;
        border-radius: 10px;
        margin-bottom: 1.5rem;
        overflow: hidden; /* Add this to clip overflow */
        }

        .coffee-img img {
        width: 100%;
        height: 100%;
        object-fit: cover; /* or 'contain' */
        border-radius: 10px;
        }



        .coffee-item h3 {
        margin-bottom: 0.8rem;
        font-size: 1.4rem;
        }

        .coffee-item p {
        margin-bottom: 1rem;
        color: #666;
        font-weight: 300;
        line-height: 1.5;
        }

        .coffee-item .price {
        font-weight: 600;
        margin-bottom: 1.5rem;
        font-size: 1.2rem;
        color: #5d4037;
        }

        .coffee-item-content {
        flex: 1;
        display: flex;
        flex-direction: column;
        }

        .coffee-item-content .price {
        margin-top: auto;
        }

        .order-btn {
        width: 100%;
        background-color: #5d4037;
        color: #f8f3e9;
        padding: 0.8rem;
        border: none;
        border-radius: 30px;
        cursor: pointer;
        font-weight: 500;
        transition: all 0.3s ease;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        margin-top: auto;
        }

        .order-btn:hover {
        background-color: #4a332c;
        transform: translateY(-2px);
        box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="sidebar">
            
            <ul>
                <li><a href="#hot">
                <span class="icon"><i style='font-size:24px' class='fas'>&#xf7b6;</i></span>
                <span class="title">Hot Coffee</span>
                </a></li>
                <li><a href="#cold">
                <span class="icon"><i style='font-size:24px' class='fas'>&#xf7a0;</i></span>
                <span class="title">Cold Coffee</span>
                </a></li>
                <li><a href="#tea">
                <span class="icon"><i style='font-size:24px' class='fas'>&#xf0f4;</i></span>
                <span class="title">Hot Tea</span>
                </a></li>
                <li><a href="#blend">
                <span class="icon"><i style='font-size:24px' class='fas'>&#xf517;</i></span>
                <span class="title">Blended Beverage</span>
                </a></li>
                <li><a href="#bottle">
                <span class="icon"><i style='font-size:24px' class='fas'>&#xf72f;</i></span>
                <span class="title">Bottled Beverages</span>
                </a></li>
                <li><a href="#bfast">
                <span class="icon"><i style='font-size:24px' class='fas'>&#xf7e5;</i></span>
                <span class="title">Breakfast</span>
                </a></li>
                <li><a href="#bread">
                <span class="icon"><i style='font-size:24px' class='fas'>&#xf7ec;</i></span>
                <span class="title">Breads</span>
                </a></li>
            </ul>
        </div>
        <div id="hot" style="margin-top: 10px; margin-bottom: 50px;"></div>
        <div class="main_container">
            <div class="item">

                <div class="cart-container">
                    <section class="menu-section">
                        <br>
                        <h2>Hot Coffee</h2>
                        <br>
                        <br>
                    <div class="coffee-items">

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/caffè_latte.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Caffè Latte</h3>
                                <p>Smooth espresso with steamed milk and rich caramel syrup.</p>
                                <div class="price">₱145</div>
                            </div>
                            <button class="order-btn">Add to cart</button>


                        </div>

                        <!-- Caffè Americano -->
                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/caffè_americano.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Caffè Americano</h3>
                                <p>Espresso shots topped with hot water for a deep, rich flavor.</p>
                                <div class="price">₱120</div>
                            </div>
                            <button class="order-btn">Add to cart</button>


                        </div>

                        <!-- Cappuccino -->
                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/cappuccino.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Cappuccino</h3>
                                <p>Espresso with equal parts steamed milk and thick foam.</p>
                                <div class="price">₱135</div>
                            </div>
                            <button class="order-btn">Add to cart</button>


                        </div>

                        <!-- Flat White -->
                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/flat_white.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Flat White</h3>
                                <p>Velvety steamed milk blended with smooth ristretto shots.</p>
                                <div class="price">₱150</div>

                            </div>
                            <button class="order-btn">Add to cart</button>


                        </div>

                        <!-- Espresso Macchiato -->
                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/caramel_macchiato.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Espresso Macchiato</h3>
                                <p>Bold espresso marked with a dollop of steamed milk foam.</p>
                                <div class="price">₱110</div>
                            </div>
                           <button class="order-btn">Add to cart</button>


                        </div>

                        <!-- Mocha -->
                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/mocha.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Mocha</h3>
                                <p>Espresso and chocolate sauce combined with steamed milk.</p>
                                <div class="price">₱155</div>
                            </div>
                           <button class="order-btn">Add to cart</button>


                        </div>

                    </div>
                    </section>
                    <br>
                    <hr id="cold" style="margin-top: 50px; margin-bottom: 50px;">
                    <br>

                    <!--COLD COFFEE MENU-->
                    <section class="menu-section" id="cold">
                    <br>
                    <h2>Cold Coffee</h2>
                    <br>
                    <div class="coffee-items">

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/iced_americano.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Iced Caffè Americano</h3>
                                <p>Espresso shots poured over water and ice for a bold and refreshing sip.</p>
                                <div class="price">₱125</div>
                            </div>
                            <button class="order-btn">Add to cart</button>

                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/iced_coffee_with_milk.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Iced Latte</h3>
                                <p>Chilled milk layered with rich espresso and served over ice.</p>
                                <div class="price">₱140</div>
                            </div>
                            <button class="order-btn">Add to cart</button>

                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/iced_caramel_macchiato.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Iced Caramel Macchiato</h3>
                                <p>Vanilla-flavored milk with ice, espresso, and caramel drizzle.</p>
                                <div class="price">₱155</div>
                            </div>
                            <button class="order-btn">Add to cart</button>

                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/cold_brew_coffee.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Cold Brew</h3>
                                <p>Slow-steeped cold brew coffee served chilled for a smooth, bold taste.</p>
                                <div class="price">₱160</div>
                            </div>
                            <button class="order-btn">Add to cart</button>

                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/iced_mocha.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Iced Mocha</h3>
                                <p>Espresso mixed with mocha sauce, milk, and ice—topped with whipped cream.</p>
                                <div class="price">₱160</div>
                            </div>
                            <button class="order-btn">Add to cart</button>

                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/iced_white_chocolate_mocha.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Vanilla Sweet Cream Cold Brew</h3>
                                <p>Cold brew topped with a house-made vanilla sweet cream for a silky finish.</p>
                                <div class="price">₱170</div>
                            </div>
                            <button class="order-btn">Add to cart</button>

                        </div>
                    </div>
                    </section>
                    <br>
                    <hr id="tea" style="margin-top: 50px; margin-bottom: 50px;">
                    <br>
                    
                    <section class="menu-section">
                    <br>
                    <h2>Hot Tea</h2>
                    <br>
                    <div class="coffee-items">

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/english_breakfast_tea.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>English Breakfast Tea</h3>
                                <p>A classic black tea blend with bold and rich flavors.</p>
                                <div class="price">₱110</div>
                            </div>
                            <button class="order-btn">Add to cart</button>

                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/earl_grey_tea.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Earl Grey Tea</h3>
                                <p>Fragrant black tea infused with the citrusy essence of bergamot.</p>
                                <div class="price">₱115</div>
                            </div>
                            <button class="order-btn">Add to cart</button>

                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/chai_tea_latte.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Chai Tea</h3>
                                <p>Spiced black tea with cinnamon, cardamom, and clove for a warming brew.</p>
                                <div class="price">₱120</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/hibiscus_tea.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Mint Herbal Tea</h3>
                                <p>A refreshing caffeine-free infusion of mint leaves.</p>
                                <div class="price">₱110</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/jade_citrus_mint_tea.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Jade Citrus Mint Green Tea</h3>
                                <p>Green tea blended with spearmint, lemon verbena, and lemongrass.</p>
                                <div class="price">₱120</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/chamomile_herbal_tea.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Chamomile Herbal Tea</h3>
                                <p>Calming, caffeine-free tea with delicate floral notes.</p>
                                <div class="price">₱115</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>
                    </div>
                    </section>
                    <br>
                    <hr id="blend" style="margin-top: 50px; margin-bottom: 50px;">
                    <br>

                    <section class="menu-section">
                    <br>
                    <h2>Frappuccino® Blended Beverage</h2>
                    <br>
                    <div class="coffee-items">

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/java_chip_frappuccino®.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Java Chip Frappuccino</h3>
                                <p>Blended coffee with mocha sauce and chocolate chips, topped with whipped cream.</p>
                                <div class="price">₱175</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/caramel_frappuccino®.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Caramel Frappuccino</h3>
                                <p>Blended coffee with caramel syrup and milk, finished with whipped cream and caramel drizzle.</p>
                                <div class="price">₱170</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/mocha_frappuccino®.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Mocha Frappuccino</h3>
                                <p>Rich mocha sauce, coffee, and milk blended with ice and topped with whipped cream.</p>
                                <div class="price">₱170</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/coffee_frappuccino®.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Vanilla Bean Crème Frappuccino</h3>
                                <p>Creamy blend of vanilla bean, milk, and ice for a smooth, caffeine-free treat.</p>
                                <div class="price">₱160</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/matcha_green_tea_crème_frappuccino®.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Matcha Green Tea Crème Frappuccino</h3>
                                <p>Blended matcha with milk and ice, topped with whipped cream for a smooth, earthy flavor.</p>
                                <div class="price">₱180</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/strawberries_&_cream_frappuccino®.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Strawberries & Crème Frappuccino</h3>
                                <p>Sweet strawberry puree and milk blended with ice, finished with whipped cream.</p>
                                <div class="price">₱175</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>
                    </div>
                    </section>
                    <br>
                    <hr id="bottle" style="margin-top: 50px; margin-bottom: 50px;">
                    <br>

                    <section class="menu-section">
                    <br>
                    <h2>Bottled Beverages</h2>
                    <br>
                    <div class="coffee-items">

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/bottled_water_(500ml).jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Bottled Water</h3>
                                <p>Pure, refreshing mineral water in a convenient grab-and-go bottle.</p>
                                <div class="price">₱50</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/bottled_cold_brew.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Bottled Cold Brew</h3>
                                <p>Slow-steeped cold brew coffee served in a bottle—smooth and bold.</p>
                                <div class="price">₱160</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/bottled_green_tea.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Bottled Iced Green Tea</h3>
                                <p>Green tea with a subtle hint of citrus, served chilled and ready to go.</p>
                                <div class="price">₱110</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/bottled_vanilla_latte.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Bottled Vanilla Latte</h3>
                                <p>Smooth espresso with milk and vanilla flavor in a bottled format.</p>
                                <div class="price">₱170</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/bottled_mocha.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Bottled Frappuccino Mocha</h3>
                                <p>Blended mocha coffee with creamy milk, chilled and ready to sip.</p>
                                <div class="price">₱165</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/orange_juice.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Orange Juice Bottle</h3>
                                <p>100% pure orange juice with no added sugar—perfectly chilled.</p>
                                <div class="price">₱90</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>
                    </div>  
                    </section>
                    <br>
                    <hr id="bfast" style="margin-top: 50px; margin-bottom: 50px;">
                    <br>

                    <section class="menu-section">
                        <br>
                        <h2>Breakfast</h2>
                        <br>
                    <div class="coffee-items">

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/classic_bacon_&_egg_sandwich.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Classic Bacon & Egg Sandwich</h3>
                                <p>Smoky bacon, a fluffy egg, and melted cheddar on a warm bun.</p>
                                <div class="price">₱145</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/sausage_egg_muffin.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Sausage & Egg Muffin</h3>
                                <p>Savory sausage patty with a perfectly cooked egg and cheese on an English muffin.</p>
                                <div class="price">₱150</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/spinach_&_cheese_quiche.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Spinach & Cheese Quiche</h3>
                                <p>Flaky pastry filled with creamy egg, spinach, and cheese blend.</p>
                                <div class="price">₱135</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/ham_&_cheese_croissant.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Ham & Cheese Croissant</h3>
                                <p>Buttery croissant with sliced ham and melted Swiss cheese.</p>
                                <div class="price">₱140</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/oatmeal_with_fruits.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Oatmeal with Fruits</h3>
                                <p>Warm whole-grain oats topped with banana slices, raisins, and brown sugar.</p>
                                <div class="price">₱120</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/egg_white_wrap.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Breakfast Wrap</h3>
                                <p>Flour tortilla filled with scrambled eggs, sausage, and cheddar cheese.</p>
                                <div class="price">₱155</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>
                    </div>
                    </section>
                    <br>
                    <hr id="bread" style="margin-top: 50px; margin-bottom: 50px;">
                    <br>

                    <section class="menu-section">
                    <br>
                    <h2>Breads</h2>
                    <br>
                    <div class="coffee-items">

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/banana_bread.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Banana Bread</h3>
                                <p>Moist and flavorful bread made with ripe bananas and a hint of cinnamon.</p>
                                <div class="price">₱95</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/chocolate_chip_loaf.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Chocolate Chip Loaf</h3>
                                <p>Soft loaf with gooey chocolate chips in every bite.</p>
                                <div class="price">₱105</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/almond_croissant.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Almond Croissant</h3>
                                <p>Flaky croissant filled with almond cream and topped with sliced almonds.</p>
                                <div class="price">₱125</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/butter_croissant.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Butter Croissant</h3>
                                <p>Classic buttery croissant, perfectly golden and crisp outside, soft inside.</p>
                                <div class="price">₱110</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/cinnamon_roll.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Cinnamon Roll</h3>
                                <p>Sweet and spiced cinnamon roll topped with vanilla icing.</p>
                                <div class="price">₱115</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>

                        <div class="coffee-item">
                            <div class="coffee-img"><img src="images/cheesy_garlic_bread.jpg" alt=""></div>
                            <div class="coffee-item-content">
                                <h3>Cheesy Garlic Bread</h3>
                                <p>Soft bread loaded with melted cheese and garlic butter.</p>
                                <div class="price">₱120</div>
                            </div>
                            <button class="order-btn">Add to cart</button>
                        </div>
                    </div>
                    </section>
                </div>
            </div>
        </div>

        </div>
        </div>
    </div>
    <div id="signup-popup" style="display:none;">
        <div class="popup-content">
            <p>Please <strong>sign up</strong> first to add items to your cart.</p>
            <button id="close-popup">Close</button>
        </div>
    </div>

    <script>      
        $(document).ready(function () {
            $(".hamburger").click(function(){
                $(".wrapper").toggleClass("collapse");
            });
        });
        $(document).ready(function() {
            $('.modal').appendTo('body');
        });
        // Show the popup on clicking any Add to cart button
        $('.order-btn').click(function(event) {
            event.preventDefault();  // prevent any default behavior
            $('#signup-popup').fadeIn();
        });

        // Close popup when clicking the close button
        $('#close-popup').click(function() {
            $('#signup-popup').fadeOut();
        });

        // Optional: close popup when clicking outside the popup content
        $('#signup-popup').click(function(e) {
            if (e.target.id === 'signup-popup') {
            $(this).fadeOut();
            }
        });
    </script> 
</body>
</html>
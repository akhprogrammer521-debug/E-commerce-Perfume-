<?php
include("database.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perfume shop</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="perfume.css">
</head>
<body>
    <!--//////////////////Header start/////////////////////-->
    <header class="header">
    <!--//////////////////Navbar start/////////////////////-->
        <a href="#" class="logo">
            <img src="pic/loooo.png" height="100px" width="100px">
        </a>
        <nav class="navbar">
            <a href="#home">home</a> 
            <a href="#about">about</a> 
            <a href="#menu">menu</a> 
            <a href="#her">for her</a> 
            <a href="#him">for him</a> 
            <a href="#gifts">gift set</a> 
            <a href="#best">best selling</a> 
            <a href="#review">review</a> 
            <a href="#contact">contact</a>
            <a href="login.php" class="link">Login</a> 
            <a href="signup.php" class="link">Signup</a>
        </nav>
    <!--//////////////////Navbar end/////////////////////-->

    <!--//////////////////icons start/////////////////////-->
        <div class="icons">
            <div class="fas fa-search" id="search-btn"></div>
            <div class="fas fa-shopping-cart" id="cart-btn"></div>
            <div class="fas fa-bars" id="menu-btn"></div>
        </div>

        <div class="search-form">
            <input type="search" id="search-box" placeholder="search here...">
            <label for="search-box" class="fas fa-search"></label>
        </div>
    <!--//////////////////icons end/////////////////////-->


    <!--//////////////////Menu start/////////////////////-->
        <div class="cart-item-container">
            <div class="cart-item">
                <span class="fas fa-times"></span>
                <img src="pic/car1.webp" height="100px" width="100px"> 
                <div class="content">
                    <h3>cart item 1</h3>
                    <div class="price">$133.9</div>
                </div>
            </div>

            <div class="cart-item">
                <span class="fas fa-times"></span>
                <img src="pic/car2.avif"  height="100px" width="100px"> 
                <div class="content">
                    <h3>cart item 2</h3>
                    <div class="price">$182.9</div>
                </div>
            </div>

            <div class="cart-item">
                <span class="fas fa-times"></span>
                <img src="pic/car3.webp"  height="100px" width="100px"> 
                <div class="content">
                    <h3>cart item 3</h3>
                    <div class="price">$205.9</div>
                </div>
            </div>
            <div class="cart-item">
                <span class="fas fa-times"></span>
                <img src="pic/car4.avif"  height="100px" width="100px"> 
                <div class="content">
                    <h3>cart item 4</h3>
                    <div class="price">$149.9</div>
                </div>
            </div>
            <a href="#" class="btn">checkout now</a>
        </div>
    <!--//////////////////Menu end/////////////////////-->    
    </header>
    <!--//////////////////Header end/////////////////////-->

    <!--//////////////////Home start/////////////////////-->
    <section class="home" id="home">
        <div class="content">
            <h3>Nothing is more memorable than a smell</h3>
            <p>Men and Women</p>
            <a href="#" class="btn">get yours now</a>
        </div>
    </section>
    <!--//////////////////Home end/////////////////////-->

    <!--//////////////////About start/////////////////////-->
    <section class="about" id="about">
        <h1 class="heading"> <span>about</span> us </h1>
        <div class="row">
            <div class="image">
                <img src="pic/222.jpg" alt="" >
            </div>
            <div class="content">
                <h3>what make us special?</h3>
                <p>best scents in best prices.. you can always return and exchange. we want you to smell the best!</p>
                <p>whenever you're our customer, we'll be the luckiest to have you</p>
                <a href="#" class="btn2">learn more</a>
            </div>
        </div>
    </section>
    <!--//////////////////About end/////////////////////-->
    <!--//////////////////Perfume products for women/////////////////////-->
    <section class="menu" id="menu">
        <h1 class="heading"> our <span>perfumes</span></h1>
        <section class="her" id="her">
        <h2 class="heading">FOR <span>HER</span></h2>
        <div class="box-container">

<!------------------------------------------------------------>
            <div class="box">
                <img src="pic/item2.jpg" alt="">
                <h2>CHANEL - chance</h2>
            </div>

 <!------------------------------------------------------------>
            <div class="box">
                <img src="pic/item3.webp" alt="">
                <h2>Tresor midnight rose - LANCOME</h2>
            </div>

 <!------------------------------------------------------------>
            <div class="box">
                <img src="pic/item4.webp" alt="">
                <h2>chanel for her</h2>
            </div>

 <!------------------------------------------------------------>
            <div class="box">
                <img src="pic/item5.webp" alt="">
                <h2>Tresor - LANCOME</h2>
 
            </div>

 <!------------------------------------------------------------>
            <div class="box">
                <img src="pic/item6.webp" alt="">
                <h2>narciso rodriquez</h2>
           
            </div>

 <!------------------------------------------------------------>
            <div class="box">
                <img src="pic/item7.webp" alt="">
                <h2>love in white - CREED</h2>
                
            </div>

 <!------------------------------------------------------------>
            <div class="box">
                <img src="pic/item8.webp" alt="">
                <h2>SI - GIORGIO ARMANI</h2>
                            </div>

<!------------------------------------------------------------>
            <div class="box">
                <img src="pic/item9.webp" alt="">
                <h2>la vie est belle - LANCOME</h2>
               
            </div>

 <!------------------------------------------------------------>
            <div class="box">
                <img src="pic/item10.webp" alt="">
                <h2>Black Opium - YvesSaintLAURENT</h2>
                
            </div>

 <!------------------------------------------------------------>
            <div class="box">
                <img src="pic/item11.webp" alt="">
                <h2>Gold incense - carrolina herrera</h2>
            </div>

 <!------------------------------------------------------------>
            
        </div>
    </section>
        <br>
        <br>
    <!--//////////////////Perfume products for men/////////////////////-->    
        <section class="him" id="him">
        <h3 class="heading2"> for <span> HIM</span></h3>
        <div class="box-container2">

 <!------------------------------------------------------------>
            <div class="box">
                <img src="pic/men1.avif" alt="">
                <h2>BOSS - bottled elixir</h2>
            </div>

 <!------------------------------------------------------------>
            <div class="box">
                <img src="pic/men2.webp" alt="">
                <h2>narciso rodriguez for him</h2>
            </div>

 <!------------------------------------------------------------>
            <div class="box">
                <img src="pic/men3.webp" alt="">
                <h2>GENTLEMAN - givenchy</h2>
            </div>

 <!------------------------------------------------------------>
            <div class="box">
                <img src="pic/men4.webp" alt="">
                <h2>JAGUAR - classic black</h2>
            </div>

 <!------------------------------------------------------------>
            <div class="box">
                <img src="pic/men5.webp" alt="">
                <h2>212</h2>
            </div>

 <!------------------------------------------------------------>
            <div class="box">
                <img src="pic/men6.webp" alt="">
                <h2>DOLCE AND GABBANA - the one</h2>
            </div>

 <!------------------------------------------------------------>
            <div class="box">
                <img src="pic/men7.webp" alt="">
                <h2>BURBERRY - touch</h2>
            </div>

 <!------------------------------------------------------------>
            <div class="box">
                <img src="pic/men8.avif" alt="">
                <h2>Yves Saint Laurent</h2>
            </div>

 <!------------------------------------------------------------>
            <div class="box">
                <img src="pic/men9.webp" alt="">
                <h2>one million</h2>
            </div>

 <!------------------------------------------------------------>
            <div class="box">
                <img src="pic/men10.webp" alt="">
                <h2>ETERNITY - air</h2>
            </div>
 <!------------------------------------------------------------>
        </div>
    </section>
<!--//////////////////Gift section/////////////////////-->
    <section class="gifts" id="gifts">
        <h2 class="heading">gift sets</h2>
        <div class="box-container3">
            <div class="box">
                <img src="pic/set1.webp" alt="">
                <h3>two set j'adore</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/set2.webp" alt="">
                <h3>mmiss dior 3 pieces </h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/set3.webp" alt="">
                <h3>dior homme with lotion </h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/set4.webp" alt="">
                <h3>CHRISTIAN DIOR 3 oud sets</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/set5.webp" alt="">
                <h3>CHRISTIAN DIOR oud perfume with candel and lotion</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/set6.jpg" alt="">
                <h3>fabian with a necklace heart shaped</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/set7.webp" alt="">
                <h3>victoria's secret bombshell boxes </h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/set8.webp" alt="">
                <h3>LOOTAH best 3 in 1</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/set9.webp" alt="">
                <h3>bath and body works teakwood scent for him set</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/set10.webp" alt="">
                <h3>benir for him gift pack with deodorant</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>
          
            <div class="box">
                <img src="pic/car1.webp" alt="">
                <h3>dior sauvage luxury pack</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/car4.avif" alt="">
                <h3>one million gift pack for him</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>          
        </div>
    </section>
    </section>

    <section class="best" id="best">
        <h1 class="heading"> our best selling<span>!</span></h1>
        <div class="box-container">

            <div class="box">
                <div class="icons">
                    <a href="#" class="fas fa-shopping-cart"></a>
                    <a href="#" class="fas fa-heart"></a>
                    <a href="#" class="fas fa-eye"></a>
                </div>
                <div class="image">
                    <img src="pic/best1.webp" alt="">
                </div>
                <div class="content">
                    <h3>LA VIE EST BELLE - lancome</h3>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <div class="price">$195 <span> $240</span></div>
                </div>
            </div>

            <div class="box">
                <div class="icons">
                    <a href="#" class="fas fa-shopping-cart"></a>
                    <a href="#" class="fas fa-heart"></a>
                    <a href="#" class="fas fa-eye"></a>
                </div>
                <div class="image">
                    <img src="pic/best2.webp" alt="">
                </div>
                <div class="content">
                    <h3>YVES SAINT LAURENT</h3>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <div class="price">$248 <span> $310</span></div>
                </div>
            </div>

            <div class="box">
                <div class="icons">
                    <a href="#" class="fas fa-shopping-cart"></a>
                    <a href="#" class="fas fa-heart"></a>
                    <a href="#" class="fas fa-eye"></a>
                </div>
                <div class="image">
                    <img src="pic/best3.webp" alt="">
                </div>
                <div class="content">
                    <h3>ZARA - orchid</h3>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <div class="price">$60 <span> $110</span></div>
                </div>
            </div>
        </div>    
    </section>

    <section class="review" id="review">
        <h1 class="heading"> customer's <span> review</span></h1>
        <div class="box-container">
            <div class="box">
                <img src="pic/quote.png" alt="" class="quote">
                <p>the besssst of the best!!!omg i'm so glad i know this website</p>
                <img src="pic/woman1.webp" alt="" class="user">
                <h3>sarah odell</h3>
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
            </div>

            <div class="box">
                <img src="pic/quote.png" alt="" class="quote">
                <p>i was not sure about this website until i actually tried this insane online shopping!.. i'm never buying from another. THANK U!</p>
                <img src="pic/man1.avif" alt="" class="user">
                <h3>michael garrix</h3>

                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                </div>

            </div>

            <div class="box">
                <img src="pic/quote.png" alt="" class="quote">
                <p>10 out pf 10. Couldn't be better for REAL..... thanks for your service defenitly i'm shopping again</p>
                <img src="pic/woman2.jpeg" alt="" class="user">
                <h3>joelle daisy</h3>
                <div class="stars">
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                </div>
            </div>
        </div>
    </section>

    <section class="contact" id="contact">
        <h1 class="heading"> <span>contact </span> us</h1>
        <div class="row">
            <iframe  class="map" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3327.026342855322!2d36.2716754749442!3d33.500691746653686!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x1518e0bcb6b5ac05%3A0xaf66b67bc8eaddff!2sCham%20City%20Center!5e0!3m2!1sen!2sae!4v1703605918425!5m2!1sen!2sae" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            <form action="">
                <h3>get in touch!</h3>
                 <div class="inputbox">
                    <span class="fas fa-user"></span>
                    <input type="text" placeholder="name">
                 </div>
                 <div class="inputbox">
                    <span class="fas fa-envelope"></span>
                    <input type="email" placeholder="email">
                 </div>
                 <div class="inputbox">
                    <span class="fas fa-phone"></span>
                    <input type="number" placeholder="number">
                 </div>
                 <input type="submit" value="contact now" class="btn">
            </form>
        </div>
    </section>

    <section class="footer">
        <div class="share">
            <a href="#" class="fab fa-facebook-f"></a>
            <a href="#" class="fab fa-twitter"></a>
            <a href="#" class="fab fa-instagram"></a>
            <a href="#" class="fab fa-pinterest"></a>
        </div>
        <div class="links">
            <a href="#home">home</a>
            <a href="#about">about</a>
            <a href="#menu">menu</a>
            <a href="#her">for her</a>
            <a href="#him">for him</a>
            <a href="#gifts">gift set</a>
            <a href="#best">best selling</a>
            <a href="#review">review</a>
            <a href="#contact">contact</a>
        </div>
        <div class="credit">
            created by <span> RAMA </span> and <span> AHMAD KHAIR</span> | all rights reserved
        </div>
    </section>

    <script src="perfume.js"></script>
</body>
</html>
<?php
    session_start();
    include("(database.php");
    if(!isset($_SESSION['valid']));
    header("location:login.php");

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    
    <header class="header">

        <a href="#" class="logo">
            <img src="pic/loooo.png" height="100px" width="100px">
        </a>
        <?php
        $id=$_SESSION['id'];
        $query = mysqli_query($conn , "SELECT* FROM form WHERE Id=$id");
        while(mysqli_fetch_assoc($query)){
            $resul_username=$result['username'];
            $resul_email=$result['email'];
            $resul_id=$result['id'];
        }
        ?>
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
            <a href="login.php">Login</a>
            <a href="signup.php" class="link">Signup</a>
        </nav>
        <div class="icons">
            <div class="fas fa-search" id="search-btn"></div>
            <div class="fas fa-shopping-cart" id="cart-btn"></div>
            <div class="fas fa-bars" id="menu-btn"></div>
        </div>

        <div class="search-form">
            <input type="search" id="search-box" placeholder="search here...">
            <label for="search-box" class="fas fa-search"></label>
    
        </div>
    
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
    </header>
    <section class="home" id="home">
        <div class="content">
            <h3>Nothing is more memorable than a smell</h3>
            <p>men's and women's</p>
            <a href="#" class="btn">get yours now</a>
        </div>
    </section>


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

    <section class="menu" id="menu">
        <h1 class="heading"> our <span>perfumes</span></h1>
        <section class="her" id="her">
        <h2 class="heading">FOR <span>HER</span></h2>
        <div class="box-container">
            <div class="box">
                <img src="pic/item2.jpg" alt="">
                <h3>CHANEL - chance</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item3.webp" alt="">
                <h3>Tresor midnight rose - LANCOME</h3>
                <div class="price">$150 <span>$240</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item4.webp" alt="">
                <h3>chanel for her</h3>
                <div class="price">$50.9 <span>$100</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item5.webp" alt="">
                <h3>Tresor - LANCOME</h3>
                <div class="price">$170.9 <span>$290</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item6.webp" alt="">
                <h3>narciso rodriquez</h3>
                <div class="price">$111 <span>$210.99</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item7.webp" alt="">
                <h3>love in white - CREED</h3>
                <div class="price">$199.99 <span>$430</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item8.webp" alt="">
                <h3>SI - GIORGIO ARMANI</h3>
                <div class="price">$132 <span>$230</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item9.webp" alt="">
                <h3>la vie est belle - LANCOME</h3>
                <div class="price">$69.99 <span>$130</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item10.webp" alt="">
                <h3>Black Opium - YvesSaintLAURENT</h3>
                <div class="price">$99.99 <span>$190</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item11.webp" alt="">
                <h3>Gold incense - carrolina herrera</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item12.webp" alt="">
                <h3>SCANDAL</h3>
                <div class="price">$50 <span>$110</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item13.webp" alt="">
                <h3>GUCCI GUILTY</h3>
                <div class="price">$87 <span>$120</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item14.webp" alt="">
                <h3>in love with YOU - EMPORIO ARMANI</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item15.webp" alt="">
                <h3>SI passione - GIORGIO ARMANI</h3>
                <div class="price">$230 <span>$300</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item16.webp" alt="">
                <h3>chanel for her</h3>
                <div class="price">$138 <span>$340</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item17.webp" alt="">
                <h3>Twilly - HERMES paris</h3>
                <div class="price">$162 <span>$190</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item18.webp" alt="">
                <h3>Twilly d'HERMES</h3>
                <div class="price">$90 <span>$219</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item19.webp" alt="">
                <h3>VALENTINO</h3>
                <div class="price">$170 <span>$296</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item20.webp" alt="">
                <h3>Cartier</h3>
                <div class="price">$280 <span>$398</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item21.webp" alt="">
                <h3>l'ambre des merveilles - HERMES</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item22.webp" alt="">
                <h3>chanel for her</h3>
                <div class="price">$59,99 <span>$125</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item23.webp" alt="">
                <h3>GUERLAIN paris</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item24.webp" alt="">
                <h3>chanel for her</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item25.webp" alt="">
                <h3>L'interdit - GIVENCHY</h3>
                <div class="price">$90 <span>$190</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item26.webp" alt="">
                <h3>CHANEL</h3>
                <div class="price">$100 <span>$180</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item27.webp" alt="">
                <h3>Prada for her</h3>
                <div class="price">$270 <span>$340</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item28.webp" alt="">
                <h3>PRADA milano</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item29.webp" alt="">
                <h3>the scent magnetic - BOSS</h3>
                <div class="price">$150 <span>$340</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item30.webp" alt="">
                <h3>AMOUAGE - ashore</h3>
                <div class="price">$30.9 <span>$140</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item31.webp" alt="">
                <h3>narciso rodriguez forever</h3>
                <div class="price">$190 <span>$340</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item32.webp" alt="">
                <h3>nomade</h3>
                <div class="price">$130.9 <span>$240</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item33.webp" alt="">
                <h3>GUCCI - flora</h3>
                <div class="price">$222 <span>$280</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/item34.webp" alt="">
                <h3>DOLCE AND GABBANA</h3>
                <div class="price">$120 <span>$240</span></div>
                <a href="#" class="btn">add to cart</a>
            </div>
        </div>
    </section>
        <br>
        <br>
        <section class="him" id="him">
        <h3 class="heading2"> for <span> HIM</span></h3>

        <div class="box-container2">
            <div class="box">
                <img src="pic/men1.avif" alt="">
                <h3>BOSS - bottled elixir</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/men2.webp" alt="">
                <h3>narciso rodriguez for him</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/men3.webp" alt="">
                <h3>GENTLEMAN - givenchy</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/men4.webp" alt="">
                <h3>JAGUAR - classic black</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/men5.webp" alt="">
                <h3>212</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/men6.webp" alt="">
                <h3>DOLCE AND GABBANA - the one</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/men7.webp" alt="">
                <h3>BURBERRY - touch</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/men8.avif" alt="">
                <h3>Yves Saint Laurent</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/men9.webp" alt="">
                <h3>one million</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/men10.webp" alt="">
                <h3>ETERNITY - air</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/men11.webp" alt="">
                <h3>COACH</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/men12.webp" alt="">
                <h3>L'homme intense</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/men13.webp" alt="">
                <h3>euphoria - calvin klein</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/men14.webp" alt="">
                <h3>real man - pure neroli</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/men15.webp" alt="">
                <h3>TITAN</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/men16.webp" alt="">
                <h3>ACQUA DI GIO - GIORGIO ARMANI</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>
            <div class="box">
                <img src="pic/men17.webp" alt="">
                <h3>SAUVAGE - dior</h3>
                <div class="price">$230.9 <span>$340</span></div>
                <a href="#" class="btn2">add to cart</a>
            </div>

        
        </div>
    </section>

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
            <a href="login.php">Login</a>
            <a href="signup.php">Signup</a>
        </div>
    </section>
        </div>
        <div class="credit">
            created by <span> RAMA </span> and <span> AHMAD KHAIR</span> | all rights reserved
        </div>
    </section>


    <script src="script.js"></script>
</body>
</html>
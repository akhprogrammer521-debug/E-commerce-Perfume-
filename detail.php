<?php 
include("database.php");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="detail.css">
    <title>View Details</title>
</head>
<body>
    
    <div class="container">
        <header>
            <a href="#" class="logo"><img src="pic/loooo.png" height="100px" width="100px"></a>
        </header>
        <div class="content">
        <?php
               /* $select_product = mysqli_query($con , "SELECT * FROM product ");
                if(mysqli_num_rows($select_product) > 0){
                $fetch_product = mysqli_fetch_assoc($select_product); */
                if (isset($_GET['product_id'])) {
                    $product_id = $_GET['product_id'];
                
                    $select_product = mysqli_query($con, "SELECT * FROM product WHERE id = $product_id");
                
                    if (mysqli_num_rows($select_product) > 0) {
                        $fetch_product = mysqli_fetch_assoc($select_product);
                    } else {
                        // Handle the case when the product ID is not valid.
                        echo "Product not found!";
                        exit;
                    }
                } else {
                    // Handle the case when the product ID is not provided in the URL.
                   
                    exit;
            ?>
        <div class="text">
            <h2><?php echo $fetch_product['name'] ?> :</h2>
            <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequatur aliquid error dignissimos ab quasi fuga voluptates assumenda quod vero saepe maiores sint, illo alias autem! Numquam vitae similique maxime dignissimos explicabo tempora nesciunt tenetur repellat.</p>
            <br>
            <a href="home.php">Go Back</a>
        </div>
        <div class="image">
            <img class="img" src="uploaded_img/<?php echo $fetch_product['image'] ?>" alt="">
        </div>
        <?php
                };
        ?>
        </div>
        
    </div>
</body>
</html>

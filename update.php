<?php
    include 'database.php' ;
    $id = $_GET['edit'];
   if(isset($_POST['update_product'])){
        $product_name = $_POST['product_name'];
        $product_price = $_POST['product_price'];
        $product_image = $_FILES['product_image']['name'];
        $product_image_tmp_name = $_FILES['product_image']['tmp_name'];
        $product_image_folder = 'uploaded_img/'.$product_image;
        if(empty( $product_name) || empty($product_price) || empty($product_image) ){
            $message[] = 'Please complete all information .' ;
        }
    else{
        $update = "UPDATE product SET name = '$product_name' ,  price = '$product_price' ,  image = '$product_image' WHERE id = $id " ;
        $result = mysqli_query($conn,$update);
        if($result){
            move_uploaded_file($product_image_tmp_name , $product_image_folder);
            
        }
        else{
            $message[] = 'Could not update the product .' ;
        }
    }
    };
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin update</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>
    <?php
        if(isset($message)){
            foreach( $message as $message){
                echo "<span calss='message'>.$message.</span>" ;  
            }
        }
    ?>
    <div class="container">
    <div class="product-form centered">
        <?php
        $select = mysqli_query($con , "SELECT* FROM product WHERE id = '$id' ");
        while($row = mysqli_fetch_assoc($select)){
        ?>
    <form action="<?php $_SERVER['PHP_SELF']?>" method="POST" enctype="multipart/form-data">
                <h2>Update the product</h2>
            <!-----------inputs------------>
                <div class="input-box">
                    <label for=""></label>
                    <input type="text" name="product_name" class="box" value="<?php $row['name']; ?>" placeholder="Enter a product name" require>
                </div>
                <div class="input-box">
                    <label for=""></label>
                    <input type="number" name="product_price" class="box" value="<?php $row['price']; ?>" placeholder="Enter a product price" require>
                </div>
                <div class="input-image">
                    <label for=""></label>
                    <input type="file" accept="image/png ,image/jpeg ,image/jpg" name="product_image" class="box-img" require>
                </div>
                <div class="input-box">
                    <input type="submit" name="update_product" class="btn" value="Update product" placeholder="password" require>
                </div>
                <a href="admin.php" class="btn">Go back</a>
            </form>
            <?php
        }
            ?>
    </div>
    </div>
</body>
</html>
<?php
    include 'database.php' ;
   if(isset($_POST['add_product'])){
        $product_name = $_POST['product_name'];
        $product_price = $_POST['product_price'];
        $product_image = $_FILES['product_image']['name'];
        $product_image_tmp_name = $_FILES['product_image']['tmp_name'];
        $product_image_folder = 'uploaded_img/'.$product_image;
        if(empty( $product_name) || empty($product_price) || empty($product_image) ){
            $message[] = 'Please complete all information .' ;
        }
    else{
        $query = "INSERT INTO product ( name , price , image ) VALUES ('$product_name','$product_price','$product_image')" ;
        $result = mysqli_query($con,$query);
        if($result){
            move_uploaded_file($product_image_tmp_name , $product_image_folder);
            $message[] = 'New product added successfully .' ;
        }
        else{
            $message[] = 'Could not add the project .' ;
        }
    }
    };
    if(isset($_GET['delete'])){
        $id = $_GET['delete'];
        mysqli_query($con , "DELETE FROM product WHERE id =$id ");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin page</title>
    <link rel="stylesheet" href="admin.css">
    <link rel="stylesheet" href="https://unicons.iconscout.com/release/v4.0.0/css/line.css"/>
</head>
<body>
    <?php
        if(isset($message)){
            foreach( $message as $message){
                echo "<span class='message'>.$message.</span>" ;  
            }
        }
    ?>
    <!-----------product------------>
    <div class="container">
        <div class="product-form">
            <form action="<?php $_SERVER['PHP_SELF']?>" method="POST" enctype="multipart/form-data">
                <h2>Add a new product</h2>
            <!-----------inputs------------>
                <div class="input-box">
                    <label for=""></label>
                    <input type="text" name="product_name" class="box" placeholder="Enter a product name" require>
                </div>
                <div class="input-box">
                    <label for=""></label>
                    <input type="number" name="product_price" min="0"  class="box" placeholder="Enter a product price" require>
                </div>
                <div class="input-image">
                    <label for=""></label>
                    <input type="file" accept="image/png ,image/avif ,image/webp , image/jpeg ,image/jpg" name="product_image" class="box-img" require>
                </div>
                <div class="input-box">
                    <input type="submit" name="add_product" class="btn" value="Add a product" placeholder="password" require>
                </div>
            </form>
        </div>
        <?php
            $result = mysqli_query($con , "SELECT * FROM product");
        ?>
        <div class="product-display">
            <table class="product-display-table">
                <thead>
                    <tr>
                        <th>Product image</th>
                        <th>Product name</th>
                        <th>Product price</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <?php
                    while($row = mysqli_fetch_assoc($result)){
                ?>
                <tr>
                        <td><img src="uploaded_img/<?php echo $row ['image']; ?>" height="100" alt=""></td>
                        <td><?php echo $row['name'] ;?></td>
                        <td><span>$</span><?php echo $row['price'] ;?></td>
                        <td>
                            <a href="update.php?edit=<?php echo $row['id'] ; ?>" class="btn"><i class="fas fa-edit"></i>edit</a>
                            <a href="admin.php?delete=<?php echo $row['id'] ; ?>" class="btn"><i class="fas fa-trash"></i>delete</a>
                        </td>
                    </tr>
                    <?php
                    };
                    ?>
            </table>   
        </div>
    </div>
</body>
</html>
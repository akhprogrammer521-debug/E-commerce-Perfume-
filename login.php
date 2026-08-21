<?php
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="login.css ">
</head>
<body>
    <div class="login-container">
        <div class="box form-box">
        <?php
    include("database.php");
    if(isset($_POST['submit']) == 'POST'){
        $email= mysqli_real_escape_string($conn,$_POST['email']);
        $password= mysqli_real_escape_string($conn,$_POST['password']);
        $resutl=mysqli_query($conn,"SELECT * FROM form WHERE email= '$email' AND password='$password' ") or die ('select error');
        $row=mysqli_fetch_assoc($resutl);
       if(is_array($row) && !empty($row)){
        $_SESSION['valid'] = $row['Email'];
        $_SESSION['username'] = $row['Username'];
        $_SESSION['password'] = $row['Password'];
        $_SESSION['id'] = $row['Id'];
       }
       else if(isset($_SESSION['valid'])){
        header("location:home.php");
       }
       else{
        echo "<div  class='message'>
            <p>This email is used , please try another one </p>
            </div>";
        echo " <a href='index.php><button class='btn'></button> </a>";
       }
      
    }
    else{
?>
            <header>Login</header>
                <form action="" method="post" >
                    <div class="field input" >
                        <label for="email">Email :</label>
                       
                        <input type="text" name="email" id="email" placeholder="email" require>
                    </div>
                        

                    <div class="field input">
                        <label for="password">password :</label>
                        
                        <input type="password" name="password" id="password" placeholder="password" require>
                    </div>
                       

                    <div class="field">
                    <input type="submit" name="submit" class="btn" value="Login" require>
                       
                    </div>
                    <div class="links">
                        Don't have an account <a href="signup.php">Sign up </a><span> here</span>
                    </div>
                </form>
           
        </div>
        <?php
    }
        ?>
    </div>
  

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>regester</title>
    <link rel="stylesheet" href="signup.css ">
</head>
<body>
    <div class="login-container">
        <div class="box form-box">
            <header>sign up</header>
                <form action="" method="post" >
                    <div class="field input" >
                        <label for="username">Username :</label>
                       
                        <input type="text" name="username" id="username" placeholder="username" require>
                    </div>
                        
                    <div class="field input" >
                        <label for="email">Email :</label>
                        <input type="email" name="email" id="email" placeholder="Email" require>
                    </div>

                    <div class="field input">
                        <label for="password">Password :</label>
                        
                        <input type="password" name="password" id="password" placeholder="password" require>
                    </div>
                       

                    <div class="field">
                        <input type="submit" name="submit" class="btn" value="Signup" require>
                       
                    </div>
                    <div class="links">
                       You have an account <a href="login.php">Login</a><span> here</span>
                    </div>
                </form>
           
        </div>
    </div>
</body>
</html>
<?php
    session_start();

    include("database.php");
    if(isset($_POST['submit'])){
        $username=$_POST['user'];
        $gmail=$_POST['email'];
        $password=$_POST['password'];
        $query=  mysqli_query($conn,"SELECT email FROM form WHERE email= '$gmail' ");
        if(mysqli_num_rows($query) != 0 ){
           
            echo "<script type='text/javascript'>alert('his email is used , please try another one')</script>";   
        }
        
        else{
          mysqli_query($conn , "INSERT INTO form(username , email , password) VALUES ('$username' , '$gmail' , '$password')") or die('error occured');
             
            
            echo "<script type='text/javascript'>alert('This registration successfully')</script>"; 
         }
    }
    
?>
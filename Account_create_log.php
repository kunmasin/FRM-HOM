<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LOGIN</title>
    <link rel="Stylesheet" href="..\FRM - HOM\Account_create.css">
</head>
<body>

<?php
    $email = $pass_word ="";
    $email_Err = $pass_word_Err = "";
    if (empty($_POST["email"])){
        $email_Err="email is required";
    }else{
        $email= test_input($_POST["email"]);
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $email_Err = "Invalid email format";
      }
     if(empty($_POST["pass_word"])){
        $pass_word_Err="Invalid Password";
     } else{
        $pass_word=test_input($_POST["pass_word"]);
     }
     

    function test_input($data){
        $data= trim($data);
        $data= stripslashes($data);
        $data= htmlspecialchars($data);
        return $data;
    }
    ?>

    <center> 
        <div class="hea">
        <h1>FARM TO HOME</h1>
        <p style="color: yellow; text-transform: uppercase;">Order Your Goods Let us get it delivered to you, safe and at a minimal price</p>
        <ul>
            <li><a href="..\FRM - HOM\Front_page.php">HOME</a></li>
            <li><a  href="#foot">ABOUT</a></li>
            <li><a href="#dev">DEVELOPERS</a></li>
        </ul>
        </div>
        
        </center>

<div id="foot" class="flow">
        <form class="container" action="Account_create_log.php" method="post" action="<?php htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
        <h3>LOGIN</h3>
        <hr>
        <label>Username or Email address:</label><br>
        <span class="error">*<?php echo $email_Err ?> </span>
        <input class="user" type="email" name="email" placeholder="Enter Your Registred Email Address" <?php echo $email;?>>
        <br>
        <label>Password:</label><br>
        <span class="error">*<?php echo $pass_word_Err ?> </span>
        <input class="user" type="password" name="pass_word" placeholder="Enter Your Registred Password" maxlength="15" <?php echo $pass_word;?>>
    
        <br>
        <label>Remember Me</label> <input class="remem" type="checkbox">
        <input class="verify" type="submit" value="LOG IN"><br>
        <a class="lost" href="#lostpass">Can not remember your password ?</a>
        <p>Hmmm, you are yet to register ? Click on <a class="myA" href="\FRM - HOM\Acoount_create.php";>Register</a> </p>
    </form>
</div>
<center>
<?php 
    if (!empty($_POST)){
         $servername= "localhost";
        $username= "root";
        $password= "";
        $dbname= "farm_to_home";
        $conn= mysqli_connect($servername,$username,$password,$dbname);
        $sql= "SELECT * FROM `registered` WHERE email  LIKE '$email' AND pass_word LIKE '$pass_word'";
    if(!$conn){
    die("Connection failed: " .mysqli_connect_error());
}else{
    
}
                if($conn->query($sql) == TRUE){
                    $sql= "SELECT * FROM `registered` WHERE email  LIKE '$email' AND pass_word LIKE '$pass_word'";
                    
            $result = $conn->query($sql);
            if ($result->num_rows > 0) {
                // output data of each row
                while($row = $result->fetch_assoc()) {
                    echo "Login Successful for :<br>"."Line ". $row["s/N"]."<br>". " - Name: " . $row["full_name"];
                    setcookie('farm_user', $row["email"], time() + (840), "/");
                    header('location: stocks.php');
                    exit;
                }
            }else{
                echo " Invalid Username and Password";
            }
            
        }else{
            echo "Error: " .$sql."<br>".$conn->error;
        }
        $conn->close();
    }
    ?>    </center>

<?php
        include "connections.php";
?>


<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>
<br>

<div class="lft">
<div id="about" class="section">
    <h3>CONTACT INFO:</h3>
    <p><Address>
        No 50, Kparumogi, Patigi, Kwara State-Nigeria
    </Address></p>
    <p>Mobile: +2349015621510</p>
    <p>Email: oniyeabdullahi00@gmail.com</p>
    <p>Website: https//farmtohome.com.ng</p>
</div>

<div id="about" class="section">
    <h3>INFORMATION</h3>
    <p>About us</p>
    <p>Delivery Information</p>
    <p>Privacy Policy</p>
    <p>Terms and Conditions</p>
    <p>Affliate Program</p>
    <p>Affliate LogIn</p>
    <p>Product Links</p>
</div>

<div id="about" class="section">
    <h3>FOLLOW US</h3>
    <p><a class="lin" href="https://www.facebook.com/oniye.akanbi?mibextid=ZbWKwL"><i class="fa-brands fa-facebook"></i> Facebook</a></p>
    <p><a class="lin" href="https://www.instagram.com/abdul_graphix?igsh=YzljYTk1ODg3Zg=="></i><i class="fa-brands fa-instagram"></i> Instagram</a></p>
    <p><a class="lin" href="https://www.tiktok.com/@oniye_abdullahi?_t=8m9OVzH2Z9i&_r=1"> <i class="fa-brands fa-tiktok"></i> Tiktok</a></p>
    <p><a class="lin" href="https://www.youtube.com/@oniyeabdullahi4040"><i class="fa-brands fa-youtube"></i> Youtube</a></p>
</div>
</div>
<footer class="footer">
    <p>&#169 Farm To Home; Powered By: Fruitful_code 2024</p>
</footer>

</body>
</html>
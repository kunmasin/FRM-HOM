<?php
include ("connections.php");    
if (!isset($_COOKIE['farm_user'])){
    header('location: Account_create_log.php');
    exit;
}
$sql="SELECT * FROM `registered` WHERE email LIKE '".$_COOKIE['farm_user']."'";
$user = array();

if($conn->query($sql) == TRUE){
    $sql="SELECT * FROM `registered` WHERE email LIKE '".$_COOKIE['farm_user']."'";
        $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        // output data of each row
        while($row = $result->fetch_assoc()) {
           $user = $row; 
        }
    }else{
        header('location: Account_create_log.php');
        exit;
    }
    
}else{
    echo "Error: " .$sql."<br>".$conn->error;
}
$conn->close();

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="Stylesheet" href="..\FRM - HOM\farm_to_hom.css">
    <title>PRODUCTS</title>

</head>
<body class="bg_stock">
<center> 
    <div class="hea">
    <h1>FARM PRODUCTS</h1>
    <p class="awade">Order Your Farm Products Let us get it delivered to you, safe and at a minimal price</p>
    <ul>
        <li><a href="..\FRM - HOM\Front_page.php">HOME</a></li>
        <li><a href="..\FRM - HOM\Acoount_create.php">REGISTER</a></li>
        <li><a href="..\FRM - HOM\Account_create_log.php">LOGIN</a></li>
        <li><a  href="#about">ABOUT</a></li>
        <li><a href="#dev">DEVELOPERS</a></li>
        
    </ul>
    </div>
    
    </center>
    <div class="cents">
        <div class="gallery">
            <a href="..\FRM - HOM\images\potatto 2.jpg">
                <img src="..\FRM - HOM\images\potatto 2.jpg" width="300px" height="150px">
            </a>
        <div class="desc">FRESH POTATO</div>
    </div>
    <div class="gallery">
        <a href="..\FRM - HOM\images\onion in basket.jpg">
            <img src="..\FRM - HOM\images\onion in basket.jpg" width="300px" height="150px">
        </a>
    <div class="desc">ONION ALLIGNED</div>
    </div>
    
     <div class="gallery">
                <a href="..\FRM - HOM\images\ysm.jpg">
                    <img src="..\FRM - HOM\images\ysm.jpg" width="300px" height="150px">
                </a>
            <div class="desc">FRESH YAM</div>
        </div>
        <div class="gallery">
            <a href="..\FRM - HOM\images\rgb colored pepper.jpg">
                <img src="..\FRM - HOM\images\rgb colored pepper.jpg" width="600px" height="400px">
            </a>
        <div class="desc">FRESH PEPPER</div>
    </div>
    <div class="gallery">
        <a href="..\FRM - HOM\images\potatto 1.jpg">
            <img src="..\FRM - HOM\images\potatto 1.jpg" width="600px" height="400px">
        </a>
    <div class="desc">FRESH POTATO</div>
    </div>
    <div class="gallery">
        <a href="..\FRM - HOM\images\beans.jpg">
            <img src="..\FRM - HOM\images\beans.jpg" width="600px" height="400px">
        </a>
    <div class="desc">NEAT BEANS</div>
    </div>
    <div class="gallery">
        <a href="..\FRM - HOM\images\onion alligned.jpg">
            <img src="..\FRM - HOM\images\onion alligned.jpg" width="600px" height="400px">
        </a>
    <div class="desc">ONION</div>
    </div>
    <div class="gallery">
        <a href="..\FRM - HOM\images\rice.jpg">
            <img src="..\FRM - HOM\images\rice.jpg" width="600px" height="400px">
        </a>
    <div class="desc">NEAT RICE</div>
    </div>
    <div class="gallery">
        <a href="..\FRM - HOM\images\rodo pepper.webp">
            <img src="..\FRM - HOM\images\rodo pepper.webp" width="600px" height="400px">
        </a>
    <div class="desc">RODO PEPPER</div>
    </div>
    <div class="gallery">
        <a href="..\FRM - HOM\images\pouring onion.jpg">
            <img src="..\FRM - HOM\images\pouring onion.jpg" width="600px" height="400px">
        </a>
    <div class="desc">ONION</div>
    </div>
    <div class="gallery">
        <a href="..\FRM - HOM\images\corn and others.jpg">
            <img src="..\FRM - HOM\images\corn and others.jpg" width="600px" height="400px">
        </a>
    <div class="desc">CORN AND OTHERS</div>
    </div>
    
    
    <div class="gallery">
        <a href="..\FRM - HOM\images\mango 1.jpeg">
            <img src="..\FRM - HOM\images\mango 1.jpeg" width="600px" height="400px">
        </a>
    <div class="desc">MANGO</div>
    </div>
    <div class="gallery">
        <a href="..\FRM - HOM\images\orange 2.webp">
            <img src="..\FRM - HOM\images\orange 2.webp" width="600px" height="400px">
        </a>
    <div class="desc">ORANGE</div>
    </div>
    <div class="gallery">
        <a href="..\FRM - HOM\images\COCONUT.jpg">
            <img src="..\FRM - HOM\images\COCONUT.jpg" width="600px" height="400px">
        </a>
    <div class="desc">COCONUT</div>
    </div>
    <div class="gallery">
        <a href="..\FRM - HOM\images\banana 2.jpg">
            <img src="..\FRM - HOM\images\banana 2.jpg" width="600px" height="400px">
        </a>
    <div class="desc">BANANA</div>
    </div>
    <div class="gallery">
        <a href="..\FRM - HOM\images\cassava (2).jpg">
            <img src="..\FRM - HOM\images\cassava (2).jpg" width="600px" height="400px">
        </a>
    <div class="desc">CASSAVA</div>
    </div>
    
    <div class="gallery">
        <a href="..\FRM - HOM\images\apple 2.jpg">
            <img src="..\FRM - HOM\images\apple 2.jpg" width="600px" height="400px">
        </a>
    <div class="desc">APPLE</div>
    </div>
    
    <div class="gallery">
        <a href="..\FRM - HOM\images\cow 1.jpeg">
            <img src="..\FRM - HOM\images\cow 1.jpeg" width="600px" height="400px">
        </a>
    <div class="desc">COW</div>
    </div>
    
    <div class="gallery">
        <a href="..\FRM - HOM\images\chicken 1.jpg">
            <img src="..\FRM - HOM\images\chicken 1.jpg" width="600px" height="400px">
        </a>
    <div class="desc">CHICKEN</div>
    </div>
    <div class="gallery">
        <a href="..\FRM - HOM\images\ram 2.jpg">
            <img src="..\FRM - HOM\images\ram 2.jpg" width="600px" height="400px">
        </a>
    <div class="desc">RAM</div>
    </div>
    <div class="gallery">
        <a href="..\FRM - HOM\images\cucumber.jpeg">
            <img src="..\FRM - HOM\images\cucumber.jpeg" width="600px" height="400px">
        </a>
    <div class="desc">CUCUMBER</div>
    </div>
    <div class="gallery">
        <a href="..\FRM - HOM\images\potatto 2.jpg">
            <img src="..\FRM - HOM\images\potatto 2.jpg" width="300px" height="150px">
        </a>
    <div class="desc">FRESH POTATO</div>
    </div>
    <div class="gallery">
    <a href="..\FRM - HOM\images\onion in basket.jpg">
        <img src="..\FRM - HOM\images\onion in basket.jpg" width="300px" height="150px">
    </a>
    <div class="desc">ONION ALLIGNED</div>
    </div>
    
    <div class="gallery">
            <a href="..\FRM - HOM\images\ysm.jpg">
                <img src="..\FRM - HOM\images\ysm.jpg" width="300px" height="150px">
            </a>
        <div class="desc">FREAH YAM</div>
    </div>
    <div class="gallery">
        <a href="..\FRM - HOM\images\onion alligned.jpg">
            <img src="..\FRM - HOM\images\rgb colored pepper.jpg" width="600px" height="400px">
        </a>
    <div class="desc">FRESH PEPPER</div>
    </div>
    <div class="gallery">
    <a href="..\FRM - HOM\images\potatto 1.jpg">
        <img src="..\FRM - HOM\images\potatto 1.jpg" width="600px" height="400px">
    </a>
    <div class="desc">FRESH POTATO</div>
    </div>
    <div class="gallery">
    <a href="..\FRM - HOM\images\beans.jpg">
        <img src="..\FRM - HOM\images\beans.jpg" width="600px" height="400px">
    </a>
    <div class="desc">NEAT BEANS</div>
    </div>
    <div class="gallery">
    <a href="..\FRM - HOM\images\onion alligned.jpg">
        <img src="..\FRM - HOM\images\onion alligned.jpg" width="600px" height="400px">
    </a>
    <div class="desc">ONION</div>
    </div>
    <div class="gallery">
    <a href="..\FRM - HOM\images\rice.jpg">
        <img src="..\FRM - HOM\images\rice.jpg" width="600px" height="400px">
    </a>
    <div class="desc">NEAT RICE</div>
    </div>
    <div class="gallery">
    <a href="..\FRM - HOM\images\rodo pepper.webp">

        <img src="..\FRM - HOM\images\rodo pepper.webp" width="600px" height="400px">
    </a>
    <div class="desc">RODO PEPPER</div>
    </div>
    <div class="gallery">
    <a href="..\FRM - HOM\images\pouring onion.jpg">
        <img src="..\FRM - HOM\images\pouring onion.jpg" width="600px" height="400px">
    </a>
    <div class="desc">ONION</div>
    </div>
    <div class="gallery">
    <a href="..\FRM - HOM\images\corn and others.jpg">
        <img src="..\FRM - HOM\images\corn and others.jpg" width="600px" height="400px">
    </a>
    <div class="desc">CORN AND OTHERS</div>
    </div>
    
    
    <div class="gallery">
    <a href="..\FRM - HOM\images\mango 1.jpeg">
        <img src="..\FRM - HOM\images\mango 1.jpeg" width="600px" height="400px">
    </a>
    <div class="desc">MANGO</div>
    </div>
    <div class="gallery">
    <a href="..\FRM - HOM\images\orange 2.webp">
        <img src="..\FRM - HOM\images\orange 2.webp" width="600px" height="400px">
    </a>
    <div class="desc">ORANGE</div>
    </div>
    <div class="gallery">
    <a href="..\FRM - HOM\images\corn 1.jpg">
        <img src="..\FRM - HOM\images\corn 1.jpg" width="600px" height="400px">
    </a>
    <div class="desc">CORN</div>
    </div>
    <div class="gallery">
    <a href="..\FRM - HOM\images\banana 1.jpeg">
        <img src="..\FRM - HOM\images\banana 1.jpeg" width="600px" height="400px">
    </a>
    <div class="desc">BANANA</div>
    </div>
    <div class="gallery">
    <a href="..\FRM - HOM\images\date 1.jpeg">
        <img src="..\FRM - HOM\images\date 1.jpeg" width="600px" height="400px">
    </a>
    <div class="desc">DATE</div>
    </div>
    
    <div class="gallery">
    <a href="..\FRM - HOM\images\corn 3.jpeg">
        <img src="..\FRM - HOM\images\corn 3.jpeg" width="600px" height="400px">
    </a>
    <div class="desc">CORN</div>
    </div>
    
    <div class="gallery">
    <a href="..\FRM - HOM\images\pack of egg.webp">
        <img src="..\FRM - HOM\images\pack of egg.webp" width="600px" height="400px">
    </a>
    <div class="desc">EGGS</div>
    </div>
    
    <div class="gallery">
    <a href="..\FRM - HOM\images\pineapple.webp">
        <img src="..\FRM - HOM\images\pineapple.webp" width="600px" height="400px">
    </a>
    <div class="desc">PINEAPPLE</div>
    </div>
    <div class="gallery">
    <a href="..\FRM - HOM\images\turkey 1.webp">
        <img src="..\FRM - HOM\images\turkey 1.webp" width="600px" height="400px">
    </a>
    <div class="desc">TURKEY</div>
    </div>
    <div class="gallery">
    <a href="..\FRM - HOM\images\watermelon 2.webp">
        <img src="..\FRM - HOM\images\watermelon 2.webp" width="600px" height="400px">
    </a>
    <div class="desc">WATERMELON</div>
    </div>
    </div>
<footer class="footer">
        <p>&#169 Farm To Home; Powered By: Fruitful_code 2024</p>
    </footer>   
</body>
</html>
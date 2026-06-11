<?php
session_start();


if (!isset($_SESSION['email']) || empty($_SESSION['email'])) {
    
    header("Location: signupin.php");
    exit();
}


?>




<html>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>Home</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald&display=swap" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="style.css">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    </head>

  
<body>
    <section class="hero">
        <div class="main-width">
            <header>
                <div class="logo">
                    <a href="main.php"><i class="fa-solid fa-e fa-fade"></i></a>
                </div>
                <nav>
                    <div class="hamb">
                        <span></span>
                        <span></span>
                        <span></span>
                    </div>

                    <ul class="nav-list">
                        <li><a href="main.php">Home</a></li>
                        <li><a href="about.php">About</a></li>
                        <li><a href="services.php">Services</a></li>
                        <li class="btn"><a href="contactus.php">Contact Me</a></li>
                        
                        <li><a href="account.php"><i class="fa-solid fa-user" style="color: #ffffff; font-size: 20px;"></i></a></li>

                    </ul>
                </nav>
            </header>

            <div class="container">
                <div class="hero-text">
                    <h3>Hi, There!</h3>
                    <h1>I Am <span class="input"></span></h1>
                    <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.</p>
                    <div class="social">
                        <a href="#"><i class="fa-brands fa-square-facebook"></i></a>
                        <a href="#"><i class="fa-brands fa-instagram"></i></a>
                        <a href="#"><i class="fa-brands fa-discord"></i></a>
                    </div>
                   <a href="services.php"> <button type="button">Hire Me</button></a> 
                </div>
            </div>
        </div>
    </section>

    <script type="text/javascript" src="js/script.js"></script>

    <script src="https://unpkg.com/typed.js@2.0.15/dist/typed.umd.js"></script>
    <script>
        var Typed = new Typed(".input", {
            strings:["Eris Mustafa.","a Web Developer","a Web Designer"],
            typeSpeed: 70,
            backSpeed: 60,
            loop: true
        });
    </script>
</body>
</html>
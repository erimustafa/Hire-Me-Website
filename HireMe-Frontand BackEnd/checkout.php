


<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>About</title>
  <link rel="stylesheet" type="text/css" href="style.css">

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald&display=swap" rel="stylesheet">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<style type="text/css">
        



    </style>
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
                        <<li><a href="account.php"><i class="fa-solid fa-user" style="color: #ffffff; font-size: 20px;"></i></a></li>

                    </ul>
                </nav>
            </header>



          <div class="checkout-form">
  <h2>Checkout</h2>
  <form action="payLogic.php" method="post">
    <label for="name">Name</label>
    <input type="text" id="name" name="name" placeholder="John Doe" required>
    <label for="email">Email</label>
    <input type="email" id="email" name="email" placeholder="johndoe@example.com" required>
    <label for="address">Address</label>
    <input type="text" id="address" name="address" placeholder="123 Main St." required>
    <label for="city">City</label>
    <input type="text" id="city" name="city" placeholder="Anytown" required>
    <label for="state">State</label>
    <input type="text" id="state" name="state" placeholder="CA" required>
    <label for="zip">Zip</label>
    <input type="text" id="zip" name="zip" placeholder="12345" required>
    <label for="card">Card Number</label>
    <input type="text" id="card" name="card" placeholder="**** **** **** ****" required>
    <label for="exp">Expiration Date</label>
    <input type="text" id="exp" name="expdate" placeholder="MM / YY" required>
    <label for="cvv">CVV</label>
    <input type="text" id="cvv" name="cvv" placeholder="***" required>
    <button type="submit">Submit</button>
  </form>
</div>


            

    

</body>
</html>
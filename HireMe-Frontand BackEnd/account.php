<?php 

	include_once('config.php');

    session_start(); include_once('config.php'); if (empty($_SESSION['email'])) { header("Location: login.php"); } $email = $_SESSION['email']; $sql = "SELECT id, emri, username, email, password FROM users WHERE email = :email"; $selectUsers = $conn->prepare($sql); $selectUsers->bindParam(":email", $email); $selectUsers->execute(); $data = $selectUsers->fetch();
    
    $sql = "SELECT id, emri, username, email, password FROM users WHERE email = :email";
    $selectUsers = $conn->prepare($sql);
    $selectUsers->bindParam(":email", $email);
    $selectUsers->execute();
    $data = $selectUsers->fetch();
 	
?>



<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Account</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Oswald&display=swap" rel="stylesheet">
        <link rel="stylesheet" type="text/css" href="style.css">

        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
        
</head>
<style type="text/css">
	body {
    
    width: 100%;
    height: 100%;
    min-height: 100vh;
    background: url(moon.png);
    background-size: cover;
    background-position: center;
}

.account-settings .user-profile {
    margin: 0 0 1rem 0;
    padding-bottom: 1rem;
    text-align: center;
}
.account-settings .user-profile .user-avatar {
    margin: 0 0 1rem 0;
}
.account-settings .user-profile .user-avatar img {
    width: 90px;
    height: 90px;
    -webkit-border-radius: 100px;
    -moz-border-radius: 100px;
    border-radius: 100px;
}
.account-settings .user-profile h5.user-name {
    margin: 0 0 0.5rem 0;
    color: white;
}
.account-settings .user-profile h6.user-email {
    margin: 0;
    font-size: 0.8rem;
    font-weight: 400;
    color: white;
}
.account-settings .about {
    margin: 2rem 0 0 0;
    text-align: center;
}
.account-settings .about h5 {
    margin: 0 0 15px 0;
    color: white;
}
.account-settings .about p {
    font-size: 0.825rem;
    color: white;
}
.form-control {
    border: 1px solid #cfd1d8;
    -webkit-border-radius: 2px;
    -moz-border-radius: 2px;
    border-radius: 2px;
    font-size: .825rem;
    background: transparent;
    color: white;
}

.card {
    background: transparent;
    -webkit-border-radius: 5px;
    -moz-border-radius: 5px;
    border-radius: 5px;
    border: 0;
    margin-bottom: 1rem;
}
</style>
<body>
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
                        
                        <li><a href="account.php"><i class="fa-solid fa-user" style="color: #ffffff;"></i></a></li>

                        <li><a href="signout.php">Log out</a></li>

                    </ul>
                </nav>
            </header>

            <form action="update.php" method="post">
            <div class="container">
<div class="row gutters">
<div class="col-xl-3 col-lg-3 col-md-12 col-sm-12 col-12">
<div class="card h-100">
	<div class="card-body">
		<div class="account-settings">
			<div class="user-profile">
				<div class="user-avatar">
					<img src="https://bootdey.com/img/Content/avatar/avatar7.png" alt="Maxwell Admin">
				</div>
				<h5 class="user-name"><?php echo $data['emri']  ?></h5>
				<h6 class="user-email"><?php echo $data['email']  ?></h6>
			</div>
			<div class="about">
				<h5>About</h5>
				<p>I'm <?php echo $data['emri']  ?>. Full Stack Designer I enjoy creating user-centric, delightful and human experiences.</p>
			</div>
		</div>
	</div>
</div>
</div>
<div class="col-xl-9 col-lg-9 col-md-12 col-sm-12 col-12">
<div class="card h-100">
	<div class="card-body">
		<div class="row gutters">
			<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
				<h6 class="mb-2 text-primary" style="color: white;">Personal Details:</h6>
			</div>
			<br>
			<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
				<div class="form-group">
					<label for="id">Id</label>
					<input type="text" class="form-control" id="fullName" name="id" placeholder="id" value="<?php echo $data['id']  ?>"  readonly>
				</div>
			</div>
			<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
				<div class="form-group">
					<label for="Name">Name</label>
					<input type="text" class="form-control" id="fullName" name="emri" value="<?php echo $data['emri']  ?>" placeholder="Name">
				</div>
			</div>
			<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
				<div class="form-group">
					<label for="Username">Username</label>
					<input type="text" class="form-control" id="fullName" name="username" value="<?php echo $data['username'] ?>" placeholder="Username">
				</div>
			</div>
			<div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 col-12">
				<div class="form-group">
					<label for="email">Email</label>
					<input type="email" class="form-control" id="eMail" name="email" value="<?php echo $data['email']  ?>" placeholder="E-mail ">
				</div>
			</div>
			
		</div>
		
			
			
		</div>

		<div class="row gutters">
			<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
				<div class="text-right">
					<a href="main.php"><button type="button" id="submit" name="submit" class="btn btn-secondary">Cancel</button></a>
					<button type="submit" id="updatesubmit" name="updatesubmit" class="btn btn-primary">Update</button>
				</div>
			</div>
		</div>
	</div>
</div>
</div>
</div>
</div>
</form>

</body>
</html>
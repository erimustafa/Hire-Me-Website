<!DOCTYPE html>
<html lang="en">
 
<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0"> 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.13.0/css/all.min.css">
  <!-- jQuery CDN Link -->
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <title>Signup and Login</title>
</head>
  <style type="text/css">
  * {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}
body{
  font-family: Arial, Helvetica, sans-serif;
  background-image: url(moon.png);
  background-size: cover;
  background-attachment: fixed;
  background-position: center;
}
/* align items center vertically and horizontally  */
.container{
  display: flex;
  justify-content: center;
  align-items:center !important;
  height: 100vh;
}
.form{
  width: 350px;
  height: 450px;
  background-color: rgba(41, 39, 39, 0.3);
  box-shadow: 0 5px 30px black;
}
.btn button {
  padding: 3px;
  margin: 30px 0px 40px 30px;
  border-style: none;
  background-color: transparent;
  color: beige;
  font-size: 18px;
  font-weight: 550;
}
.formGroup{
  display: flex;
  justify-content: center;
}
.formGroup input{
  border: none;
  width: 80%;
  border-bottom: 2px solid white;
  padding: 10px;
  margin-bottom: 20px;
  font-size: 14px;
  font-weight: bold;
  background-color: transparent;
  color: white;
}
input:focus {
  outline: none !important;
  border-bottom: 2px solid rgb(91, 243, 131);
  font-size: 17px;
  font-weight: bold;
  color: white;
}
::placeholder {
  color: white;
}
.checkBox{
  display: flex;
  justify-content: center;
  margin: 16px!important;
}
 
#checkbox{
  margin-right: 10px;
  height: 15px;
  width: 15px;
}
.text{
  color: rgb(199, 197, 197);
  font-size: 13px;
}
.btn2{
  padding: 10px;
  width: 150px;
  border-radius: 20px;
  background-color: rgb(10, 136, 43);
  border-style: none;
  color: white;
  font-weight: 600;
}
.btn2:hover{
  background-color: rgba(10, 136, 43, 0.5);
}
.btn button:hover{
  border-bottom: 2px solid rgb(91, 243, 131);
}
 
/* hide signup form */
.login{
  display: none;
}
 
/* Login form code */
.login{
  margin-top: 40px;
}
.login .checkBox{
  margin-top: 30px !important;
}

#togglePassword{
  margin-left: -17px; 
cursor: pointer;
color: white;
margin-top: 8px;
}


#togglePassword1{
  margin-left: -17px; 
cursor: pointer;
color: white;
margin-top: 8px;
}

#togglePassword2{
  margin-left: -17px; 
cursor: pointer;
color: white;
margin-top: 8px;
}
</style>

<body>
  <div class="container">
    <div class="form">
      <div class="btn">
        <button class="signUpBtn">SIGN UP</button>
        <button class="loginBtn">LOG IN</button>
      </div>
      <form class="signUp" action="register.php" method="post">
         <div class="formGroup">
          <input type="text" id="userName" placeholder="Name" name="emri" autocomplete="off">
        </div>
        <div class="formGroup">
          <input type="text" id="userName" placeholder="Username" name="username" autocomplete="off">
        </div>
        <div class="formGroup">
          <input type="email" placeholder="E-mail" name="email" required name="email" autocomplete="off">
        </div>
        <div class="formGroup">
          <input type="password" id="password" placeholder="Password" name="password" required autocomplete="off">
          <i class="far fa-eye" id="togglePassword"></i>
        </div>
        <div class="formGroup">
          <input type="password" id="confirmPassword" placeholder="Confirm Password" name="confirm_password" required autocomplete="off">
          <i class="far fa-eye" id="togglePassword1"></i>
        </div>
        <div class="checkBox">
          <input type="checkbox" name="checkbox" id="checkbox" required>
          <span class="text">I agree with term & conditions</span>
        </div>
        <div class="formGroup">
          <button type="submit" class="btn2" name="submit">REGISTER</button>
        </div>
 
      </form>
        
      <!------ Login Form -------- -->
      <form class="login" action="loginLogic.php" method="post">
        
        <div class="formGroup">
          <input type="email" placeholder="E-mail" name="email" required autocomplete="off">
        </div>
        <div class="formGroup">
          <input type="password" id="password1" placeholder="Password" name="password" required autocomplete="off">
          <i class="far fa-eye" id="togglePassword2"></i>      
        </div>
        <div class="checkBox">
          <input type="checkbox" name="checkbox" id="checkbox">
          <span class="text">Keep me signed in on this device</span>
        </div>
        <div class="formGroup">
          <button type="submit" class="btn2" name="submit">Log in</button>
        </div>
 
      </form>
 
    </div>
  </div>

  <script >
    
 
$('.loginBtn').click(function(){
  $('.login').show();
  $('.signUp').hide();
  /* border bottom on button click */
  $('.loginBtn').css({'border-bottom' : '2px solid #ff4141'});
  /* remove border after click */
  $('.signUpBtn').css({'border-style' : 'none'});
});
 
 
/* Show sign Up form on button click */
 
$('.signUpBtn').click(function(){
  $('.login').hide();
  $('.signUp').show();
  /* border bottom on button click */
  $('.signUpBtn').css({'border-bottom' : '2px solid #ff4141'});
   /* remove border after click */
   $('.loginBtn').css({'border-style' : 'none'});
});

  </script>
  <script type="text/javascript">
    const togglePassword = document.querySelector('#togglePassword');
  const password = document.querySelector('#password');

  togglePassword.addEventListener('click', function (e) {
    // toggle the type attribute
    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
    password.setAttribute('type', type);
    // toggle the eye slash icon
    this.classList.toggle('fa-eye-slash');
});

  </script>

  <script type="text/javascript">
    const conftogglePassword = document.querySelector('#togglePassword1');
  const confpassword = document.querySelector('#confirmPassword');

  conftogglePassword.addEventListener('click', function (e) {
    // toggle the type attribute
    const type = confpassword.getAttribute('type') === 'password' ? 'text' : 'password';
    confpassword.setAttribute('type', type);
    // toggle the eye slash icon
    this.classList.toggle('fa-eye-slash');
}); 
  </script>

  <script type="text/javascript">
    const logtogglePassword = document.querySelector('#togglePassword2');
  const logpassword = document.querySelector('#password1');

  logtogglePassword.addEventListener('click', function (e) {
    // toggle the type attribute
    const type = logpassword.getAttribute('type') === 'password' ? 'text' : 'password';
    logpassword.setAttribute('type', type);
    // toggle the eye slash icon
    this.classList.toggle('fa-eye-slash');
});
</script>
  

  

  
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
</body>
 
</html>
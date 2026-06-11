<?php 

  
	session_start();

	include_once('config.php');

	if(isset($_POST['submit']))
	{
		
		$email = $_POST['email'];

		
		$password = $_POST['password'];

		
		if (empty($email) || empty($password)) {

			
			echo "Please fill in all fields
			";

		}
		else{

			
			$sql = "SELECT id, emri, username, email, password  FROM users WHERE email=:email";
			$selectUsers = $conn->prepare($sql);
			$selectUsers->bindParam(":email", $email);
			$selectUsers->execute();
			$data = $selectUsers->fetch();
			// var_dump($data);

			
			if ($data == false) {
				echo "The user does not exist
				";
			}else{

					
				if (password_verify($password, $data['password'])) {
					
					$_SESSION['id'] = $data['id'];
					$_SESSION['emri'] = $data['emri'];
					$_SESSION['username'] = $data['username'];
					$_SESSION['email'] = $data['email'];					
					$_SESSION['is_admin'] = $data['is_admin'];

					
					header('Location: main.php');
				}
				else{
					
					echo "The password is not valid
					";
				}

			}

		}


	}


 ?>
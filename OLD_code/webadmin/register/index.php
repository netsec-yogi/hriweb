<?php  
	$path = '/var/www/htdocs/'; 
	include_once '/usr/src/_includes/magicquotes.inc.php'; 
	include  '/usr/src/_includes/db.inc.php'; 
	include_once  '/usr/src/_includes/helpers.inc.php';
	require_once '/usr/src/lib/password_compatibility_library.php';

	if (isset($_POST['email']) && $_POST['password_new'] && $_POST['password_repeat']) 
	{
		//process registration 
		//check for empty fields
		if (empty($_POST['email']) || empty($_POST['password_new']) || empty($_POST['password_repeat']))
		{
			$error = "All fields are required.";
			include $path . '_includes/error.html.php';
			exit();
		} 
		elseif ($_POST['password_new'] != $_POST['password_repeat']) 
		{
			$error = "Both the password fields should match. Please re-enter your password.";
			include $path . '_includes/error.html.php';
			exit();
		} 
		else

		{
			$email = $_POST['email']; 
			$password = md5($_POST['password_new'] . 'hridbtoppriorityissecurity');
			$hash = password_hash ($password, PASSWORD_BCRYPT);

		} 
      
		// check whether the user is already registered
		try 
		{
			$sql = "SELECT email, password FROM users
							WHERE (email = :email AND password != '')";
			
			$s = $pdo->prepare($sql);
			$s->bindValue(':email', $email);
			$s->execute();
		}
	  	catch (PDOException $e) 
	  	{
	  		$error = 'Error finding the selected email.';
	  		include $path . '_includes/error.html.php';
	  		exit();
	  	}

	  	// proceed only when password field is empty
	  	if ($s->rowCount() == 0) 
	  	{
    			try 
    			{
    				$sql = "UPDATE users SET 
					password = :password
					WHERE email = :email"; 

			  $s = $pdo->prepare($sql);	 

			  $s->bindValue(':password', $hash);
			  $s->bindValue(':email', $email);
			  $s->execute();
			  $count = $s->rowCount();
			}
			catch (PDOException $e) 
			{
				$error = 'Unable to register the user. Please contact the Database adminstrator.';
				include $path . '_includes/error.html.php';
				exit();
			}	  	

			if ($count == 1) 
			{
				$GLOBALS['success'] = 'Registered Successfully. You can now log in!';
				header('Location: ../');
			}
			else 
			{
				$error = 'Looks like, at present, you don\'t have privileges to use this facility. 
									Please contact Systems Manager.';
				include $path . '_includes/error.html.php'; 
				exit();
			}
		}
		else 
		{
			$error = 'You are already registered.  Please login <a href="../">here</a>. If you forgot your 
					password, please contact Systems Manager.';
	  		include $path . '_includes/error.html.php';
	  		exit();
		}
	}
	else 
	{
		include 'register.html.php';
		exit();
	}
?>

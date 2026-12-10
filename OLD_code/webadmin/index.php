<?php 
	

	$path = getcwd() . '/../';

	include_once '/usr/src/_includes/magicquotes.inc.php';
	require_once '/usr/src/_includes/access.inc.php'; 
	include_once '/usr/src/_includes/helpers.inc.php';
	
	$pagetitle = 'HRI CONTENT MANAGEMENT SYSTEM'; 

	//log in first!
	if (!userIsLoggedIn()) 
	{
		include 'login.html.php'; 
  	exit();
	}

	else
	{
	
		include '/usr/src/_includes/db.inc.php';

		//build the list of users
		try
		{
			$sql = "SELECT people.id, CONCAT_WS(' ', first_name, middle_name, last_name) AS name, users.email
							FROM people
							LEFT JOIN users ON people.id = users.people_id 
							WHERE users.email = :email";
			$s = $pdo->prepare($sql);
			$s->bindValue(':email', $_SESSION['email']);
	    $s->execute();
		}
		catch (PDOException $e)
		{
			$error = 'Error Fetching names' . $e->getMessage();
			include $path . '_includes/error.html.php';
			exit();
		}

		// $row = $s->fetch();
		$name = '';
		foreach ($s as $row) 
		{
			$user[] = array(
			'id' => $row['id'], 
			'name' => $row['name'], 
			'email' => $row['email']);
		}
		include $path . 'webadmin/content.inc.html.php';
	}



<?php  
	$path = getcwd() . '/../../../';
	
	include $path . '_includes/db.inc.php';
	$data = '';

	if (isset($_POST['value'])) 
	{
		$searchq = $_POST['value'];
  	$searchq = preg_replace("#[^0-9A-Z]#i", "", $searchq);	

  	try 
  	{
  		$sql = "SELECT email FROM people WHERE email LIKE ':email'";
  		$placeholders[':email'] = '%' . $searchq . '%';
  		$s = $pdo->prepare($sql);
  		$s->execute($placeholders);
  		$count = $s->rowCount();
  	}
  	catch (PDOException $e) 
  	{
  		$error = 'Erro fetching email IDs' . $e->getMessage();
  		include $path . '_includes/error.html.php';
  		exit();
  	}

  	if ($count > 0) 
  	{
  		foreach ($s as $row) 
  		{
  			$emails[] = array('email' => $row['email']);
  		}
  		foreach ($emails as $email) 
  		{
  			$data .= '<div>' . $email['email'] . '</div>';
  		}
  	} 
  	else 
  	{
  		$data .= '<div class="error">No matching email IDs.</div>';
  	}
	}

	echo $data;
?>
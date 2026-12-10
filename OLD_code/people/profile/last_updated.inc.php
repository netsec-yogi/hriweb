<?php 
	try 
	{
		$s = pub_last_updated($email);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching the last modified time of selected publications.';
		include $path . '_includes/error.html.php';
		exit();
	}

	if ($s->rowCount() == 1) 
	{
		$row = $s ->fetch();
		$pub_last_updated = $row['last_updated'];
	} 
	
	$file_last_updated = date("M d, Y @ h:ia", filemtime($file)); 

	$lastmod = max($pub_last_updated, $pub_last_updated);

	
<?php 
	//people last modified 
	try 
	{
		$s = members_last_updated();
	}
	catch (PDOException $e)
	{
		$error = 'Error fetching last modified time of members.';
		include '_includes/error.html.php';
		exit();
	}

	$row = $s->fetch();
	$members_last_updated = html(trim($row['last_updated']));

	$file_last_updated = date("d-m-Y @ h:ia", filemtime($file));

	$lastmod = max($members_last_updated, $file_last_updated);

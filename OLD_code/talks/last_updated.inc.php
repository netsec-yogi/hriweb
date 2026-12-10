<?php 
	//talks last modified
	try 
	{
		$s = talks_last_updated();
	}
	catch (PDOException $e)
	{
		$error = 'Error fetching last modified time of talks.';
		include '_includes/error.html.php';
		exit();
	}

	$row = $s->fetch();
	$talks_last_updated = html(trim($row['last_updated']));

	$file_last_updated = date("d-m-Y @ h:ia", filemtime($file));

	$lastmod = max($talks_last_updated, $file_last_updated);
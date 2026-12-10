<?php 
	//tenders last modified 
	try 
	{
		$s = tenders_last_updated();
	}
	catch (PDOException $e)
	{
		$error = 'Error fetching last modified time of members.';
		include '_includes/error.html.php';
		exit();
	}

	$row = $s->fetch();
	$tenders_last_updated = html(trim($row['last_updated']));

	$file_last_updated = date("d-m-Y @ h:ia", filemtime($file));

	$lastmod = max($tenders_last_updated, $file_last_updated);
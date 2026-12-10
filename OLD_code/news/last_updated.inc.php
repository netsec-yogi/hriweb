<?php 
	//news last modified 
	try 
	{
		$s = news_last_updated();
	}
	catch (PDOException $e)
	{
		$error = 'Error fetching last modified time of news.';
		include '_includes/error.html.php';
		exit();
	}

	$row = $s->fetch();
	$news_last_updated = html(trim($row['last_updated']));

	$file_last_updated = date("d-m-Y @ h:ia", filemtime($file));

	$lastmod = max($news_last_updated, $file_last_updated);
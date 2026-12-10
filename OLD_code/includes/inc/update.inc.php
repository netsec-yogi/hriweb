<?php 
	//include.php 
	$file = __FILE__; 
	$lastmod = date("M d, Y @ h:ia", filemtime($file)); 
	echo "Last updated: " . $lastmod; 
	?>

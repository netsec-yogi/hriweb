<?php 
	if (isset($_POST)) 
	{
		$id 						= html(trim($_POST['id']));
		$publication_id = html(trim($_POST['publication_id']));
		$Top5 					= html(trim($_POST['Top5']));
	}
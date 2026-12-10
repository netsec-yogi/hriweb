<?php 
	if (isset($_POST)) 
	{
		$id  = html(trim($_POST['id'])); 
		$publication_id = html(trim($_POST['publication_id']));
		$author_others = html(trim($_POST['author_others']));
		$author_belong_hri = html(trim($_POST['author_belong_hri']));
		
		if (isset($_POST['Top5'])) { $Top5 = html(trim($_POST['Top5'])); }

		if (!isset($_POST['author_hri']) || $_POST['author_hri'] == '') 
		{
			echo "Minimum one of the authors of the publication must be from HRI. Please select your name from 'Collaborators from HRI' and you can click 'No', in case, your affiliation does not read HRI in this publication. Click &lsquo;back&rsquo; and try again.";
      include $path . '_includes/error.html.php';
      exit();
		}
		else { $author_hri = $_POST['author_hri']; }

		if (!isset($_POST['discipline']) || $_POST['discipline'] == '') 
		{
			$error = 'Choose the discipline/department. Click &lsquo;back&rsquo; and try again.';
      include $path . '_includes/error.html.php';
      exit();
		}
		else { $discipline_id = $_POST['discipline']; }
	}
<?php 
	//form validation
	if (isset($_POST))
	{
		//uploaded_by 
	       //	$uploaded_by = $name;

		$uploaded_by = 'Sanjai Verma';
		//affiliation
		$aff_id				= html(trim($_POST['aff_id']));
		$aff_name 		= html(trim($_POST['aff_name']));
		$aff_name_hi 		= html(trim($_POST['aff_name_hi']));
		$place				= html(trim($_POST['place']));
		$place_hi				= html(trim($_POST['place_hi']));
		$country 			= html(trim($_POST['country']));
		$country_hi 			= html(trim($_POST['country_hi']));
		$aff_acronym 	= html(trim($_POST['aff_acronym']));
		$aff_acronym_hi 	= html(trim($_POST['aff_acronym_hi']));

	  if (!isset($_POST['aff_name']) or $aff_name == '')
	  {
	    $error = 'You cannot submit the form leaving affiliation name empty.
	        Click &lsquo;back&rsquo; and try again.';
	    include $path . '_includes/error.html.php';
	    exit();
	  }
	}

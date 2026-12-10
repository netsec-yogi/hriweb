<?php  
	if (isset($_POST)) 
	{
		$speaker_id 		= html(trim($_POST['speaker_id'])); 

		//first name
		if (isset($_POST['first_name']) and trim($_POST['first_name']) != '') 
		{
			$first_name 		= html(trim($_POST['first_name'])); 
			$first_name_hi 		= html(trim($_POST['first_name_hi'])); 
		}
		else { 
		$first_name = ''; 
		$first_name_hi = ''; 
		}

		//middle name
		if (isset($_POST['middle_name']) and trim($_POST['middle_name']) != '') 
		{
			$middle_name 		= html(trim($_POST['middle_name'])); 
			$middle_name_hi 		= html(trim($_POST['middle_name_hi'])); 
		}
		else { 
		$middle_name = ''; 
		$middle_name_hi = ''; 
		}
		
				

		//last name
	    if (!isset($_POST['last_name']) or trim($_POST['last_name']) == '')
	    {
	      $error = 'Last name is mandatory.
	          Click &lsquo;back&rsquo; and try again.';
	      include $path . '_includes/error.html.php';
	      exit();
	    }
	    else { 
		$last_name = html(trim($_POST['last_name'])); 
		$last_name_hi = html(trim($_POST['last_name_hi'])); 

		}

	  //uploaded by
	  $uploaded_by = $name;

	}

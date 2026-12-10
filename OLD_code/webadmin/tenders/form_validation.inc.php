<?php 
	// form validation
	if ($_POST) 
	{
		include 'roles.inc.php';
		$uploaded_by = $role;

		if ($role == 'Account Administrator' || $role == 'Tender Admin' 
				|| $role == 'Tender Admin Engg' || $role == 'Tender Admin SPO') 
    {
      $visibility = 'yes';
    }
    else { $visibility = 'no'; }

		$tender_id = html($_POST['tender_id']); 
		$ref_no = html(trim($_POST['ref_no'])); 
		$tender_content = htmlpurify(trim($_POST['tender_content'])); 

		$tender_category = html(trim($_POST['tender_category'])); 

		// $current_archive = html(trim($_POST['current_archive']));
		if (isset($_POST['current_archive']))
    {
      $current_archive = html(trim($_POST['current_archive']));
    }
    else
    {
      $current_archive = 'archive';
    }
    
		$tender_sub_date = html(trim($_POST['tender_sub_date'])); 
		$tender_sub_time = $_POST['tender_sub_time']; 

		$tender_open_date = html(trim($_POST['tender_open_date'])); 
		$tender_open_time = $_POST['tender_open_time']; 

		//check submission and open dates
		if ($tender_sub_date > $tender_open_date) 
		{
			$error = 'Please check the tender submission and open dates.
								Click &lsquo;back&rsquo; and try again.';
			include $path . '_includes/error.html.php';
			exit();
		}

		//extended submission date
		if (isset($_POST['tender_ext_sub_date'])) 
		{
			$tender_ext_sub_date = $_POST['tender_ext_sub_date'];	
		}
		elseif ($tender_ext_sub_date == '0000-00-00') 
		{
			$tender_ext_sub_date = '';
		}
		else { $tender_ext_sub_date = ''; } 

		//extended submission time
		if ($tender_ext_sub_date != '') 
		{
			$tender_ext_sub_time = $_POST['tender_ext_sub_time'];
		}
		else { $tender_ext_sub_time = ''; } 

		//extended opening date
		if (isset($_POST['tender_ext_date'])) 
		{
			$tender_ext_date = $_POST['tender_ext_date'];
		}
		elseif ($tender_ext_date == '0000-00-00')
		{
			$tender_ext_date = '';
		}
		else { $tender_ext_date = '';} 

		//extended opening time
		if ($tender_ext_date != '') 
		{
			$tender_ext_time = $_POST['tender_ext_time'];
		}
		else { $tender_ext_time = ''; } 

		if (isset($tender_ext_sub_date) && isset($tender_ext_date)) 
		{
			if (($tender_open_date > $tender_ext_sub_date) && ($tender_ext_sub_date > $tender_ext_date)) 
			{
				$error = 'Check the extended submission and open dates.
									Click &lsquo;back&rsquo; and try again.';
				include $path . '_includes/error.html.php';
				exit();
			}
		}

		//check the required fields 
	  if ($ref_no == '') 
	  {
	    $error = 'Please enter the reference number of the tender; this is required.
	        Click &lsquo;back&rsquo; and try again.';
	    include $path . '_includes/error.html.php';
	    exit();
	  }
	  elseif ($tender_content == '')
	  {
	    $error = 'You cannot submit the form leaving the tender description empty.
	        Click &lsquo;back&rsquo; and try again.';
	    include $path . '_includes/error.html.php';
	    exit();
	  }
	  elseif ($tender_sub_date == '' || $tender_open_date == '') 
	  {
	    $error = 'Last date &amp; time for submission of tender and date &amp; of tender 
	      opening CANNOT BE LEFT empty. Click &lsquo;back&rsquo; and try again.';
	      include $path . '_includes/error.html.php';
	      exit();
	  }
	}

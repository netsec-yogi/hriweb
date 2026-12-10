<?php 
	if (isset($_POST))
	{
		$designation_id = html(trim($_POST['designation_id']));
		// designation rank
		if (!isset($_POST['designation_rank']) OR trim(html($_POST['designation_rank'])) == '') 
		{
			$error = 'Please add designation rank.
	        Click &lsquo;back&rsquo; and try again.';
	    include $path . '_includes/error.html.php';
	    exit();
		}
		elseif (trim($_POST['designation_rank']) != '') 
		{			

			if (preg_match('/^[ad-]+([0-9]{3})$/',  trim($_POST['designation_rank']))) 
			{  
				$designation_rank = html(trim($_POST['designation_rank']));

			} 
			else 
			{  
				$_SESSION['error'] = "Designation rank should be of the form 'ad-' followed by numeric values '00' from '999'. For e.g., ad-01" ;
				$pageTitle = 'Add/Edit designation rank';
				$action = 'editrank';
				
				include 'form_designation_rank.html.php';

				exit();
			}  
		}

	}

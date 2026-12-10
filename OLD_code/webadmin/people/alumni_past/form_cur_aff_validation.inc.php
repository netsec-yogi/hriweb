<?php 
	//validate
    if (isset($_POST)) 
    {
        $id = html(trim($_POST['id']));
        $mem_status = html(trim($_POST['mem_status']));
    }

    //Affiliation
    if ($_POST['affiliation'] == '')
    {
      $error = 'You must choose current affiliation for this member to update.
          Click &lsquo;back&rsquo; and try again.';
      include $path . '_includes/error.html.php';
      exit();
    }

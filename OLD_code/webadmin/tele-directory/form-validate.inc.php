<?php  
  
  date_default_timezone_set('Asia/Kolkata');
  // echo '<pre>'; print_r($_POST); echo '</pre>'; exit();
  //id 
    $id = html(trim($_POST['id'])); 

	//Service name
    if (trim($_POST['common_service']) != '') 
    {
      $common_service = html(trim($_POST['common_service'])); 
    }
    else 
    {
      $error = 'Name is mandatory; don\'t try to leave simple white spaces here!
              Click &lsquo;back&rsquo; and try again.';
    include $path . '_includes/error.html.php';
    exit();
    } 

  // telephone number
    if (trim($_POST['telephone']) != '') 
    {
      $telephone = html(trim($_POST['telephone'])); 
    }
    else 
    {
      $error = 'Please enter the phone number. This field is mandatory; don\'t try to leave simple white spaces here!
              Click &lsquo;back&rsquo; and try again.';
    include $path . '_includes/error.html.php';
    exit();
    }

   

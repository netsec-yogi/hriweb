<?php  
	// Display the list
	try
  {
    
    $s = get_direct_numbers_hri();   
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching list of required data from the database!';
    include $path . 'includes/error.html.php';
    exit();
  }
	
	
  
  if ($s->rowCount() > 0)
  {
  	foreach ($s as $row)
    {
      $hri_numbers[] = array(
        'id' => $row['id'], 
        'common_service' => $row['common_service'], 
        'telephone' => $row['telephone'],
        'entered_date' => $row['entered_date'],
        'entered_time' => $row['entered_time'],
        'entered_by' => $row['entered_by'],
        'last_updated_date' => $row['last_updated_date'],
        'last_updated_time' => $row['last_updated_time'],
        'last_updated_by' => $row['last_updated_by']); 
    }
    if (userHasRole('Account Administrator')) 
    {
      include $path . 'webadmin/tele-directory/common_services_admin.html.php';
    }
    else 
    { 
      include $path . 'webadmin/tele-directory/common_services.html.php'; 
    }
      
  }
  
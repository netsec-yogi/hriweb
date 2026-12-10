<?php 
	//build the list of school/workshop/conf/meeting
    //courtesy: http://jadendreamer.wordpress.com/2011/03/16/php-tutorial-put-mysql-enum-values-into-drop-down-select-box/
    try 
    {
      $s = get_meeting_category();
    }
    catch (PDOException $e) 
    {
      $error = 'Error fetching list of meeting categories.';
      include $path . '_includes/error.html.php';
      exit();
    }
    
    foreach ($s as $row) 
    {
      $setlists[] = array('COLUMN_TYPE' => $row['COLUMN_TYPE'], );
    }
    //spilitting each field 
    foreach ($setlists as $setitem) 
    {
        $setlist = explode(",", str_replace("'", "", substr($setitem['COLUMN_TYPE'], 5, strlen($setitem['COLUMN_TYPE'])-7)));
    }

    //build the list of enum field
    try 
    {
      $s = get_nat_int();
    }
    catch (PDOException $e) 
    {
      $error = 'Error fetching list of ENUM field';
      include $path . '_includes/error.html.php';
      exit();
    }
    
    foreach ($s as $row) 
    {
      $enumlists[] = array('COLUMN_TYPE' => $row['COLUMN_TYPE'], );
    }
    //spilitting each field 
    foreach ($enumlists as $item) 
    {
        $enumlists = explode(",", str_replace("'", "", substr($item['COLUMN_TYPE'], 5, strlen($item['COLUMN_TYPE'])-7)));
    }

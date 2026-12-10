<?php 
	try 
    {
      /*$result = $pdo->query(
        "SELECT COLUMN_TYPE FROM INFORMATION_SCHEMA.COLUMNS
         WHERE TABLE_NAME = 'meetings' AND COLUMN_NAME = 'school_workshop_conf_meeting'"); */
      $s = get_news_awards_category();
    }
    catch (PDOException $e) 
    {
      $error = 'Error fetching list of meeting categories.' ;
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
   
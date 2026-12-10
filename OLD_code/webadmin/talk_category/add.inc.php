<?php 
	//Add new talk_category
    try
    {
      $s = add_talk_category($talk_category_id, $talk_category_name, $talk_category_name_hi);
    }
    catch (PDOException $e)
    {
      $error = 'Error adding details in talk_category table.';
      include $path . '_includes/error.html.php';
      exit();
    }

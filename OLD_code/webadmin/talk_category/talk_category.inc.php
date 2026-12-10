<?php 
	try
  {
    $s = get_all_talk_category();
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching talk categories from the database!';
    include $path . '_includes/error.html.php';
    exit();
  }

  foreach ($s as $row)
  {
    $talk_categories[] = array('talk_category_id' => $row['talk_category_id'], 
				'talk_category_name' => $row['talk_category_name'],
				'talk_category_name_hi' => $row['talk_category_name_hi']);
  }

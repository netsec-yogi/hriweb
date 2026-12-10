<?php 
	try
  {
    $talk_category_id = html(trim($_POST['talk_category_id']));
    $s = edit_talk_category($talk_category_id);
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching the desired talk category name.';
    include $path . '_includes/error.html.php';
    exit();
  }

  $row = $s->fetch();

  $talk_category_name = $row['talk_category_name'];
  $talk_category_name_hi = $row['talk_category_name_hi'];
  $talk_category_id = $row['talk_category_id'];

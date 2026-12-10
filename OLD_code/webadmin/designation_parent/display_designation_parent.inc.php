<?php 
	try
  {
    $parent_id = html(trim($_POST['parent_id']));
    $s = edit_designation_parent($parent_id);
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching the desired designation parent name.';
    include $path . '_includes/error.html.php';
    exit();
  }

  $row = $s->fetch();

  $parent_name = $row['parent_name'];
  $parent_id = $row['parent_id'];
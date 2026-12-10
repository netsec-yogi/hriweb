<?php 
	try
  {
    $discipline_id = html(trim($_POST['discipline_id']));
    $s = edit_discipline($discipline_id);
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching the desired discipline name.';
    include $path . '_includes/error.html.php';
    exit();
  }

  $row = $s->fetch();

  $discipline_name = $row['discipline_name'];
  $discipline_id = $row['discipline_id'];
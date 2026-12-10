<?php 
  //fetach the discipline to be translated/edited
  try
  {
  	$discipline_id = html(trim($_POST['discipline_id']));

        $s = get_discipline_en_hi($discipline_id);
  }
  catch (PDOException $e)
  {
    $error = 'Error fetching the desired discipline name.';
    include $path . '_includes/error.html.php';
    exit();
  }

  $row = $s->fetch();

  $discipline_id = $row['discipline_id'];
  $discipline_name = $row['discipline_name'];
  $discipline_name_hi = $row['discipline_name_hi'];
  

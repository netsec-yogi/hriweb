<?php 
	try
  {
    //update discipline table
     $sql = 'UPDATE discipline SET 
        discipline_name = :discipline_name, 
        discipline_id = :discipline_id 
        WHERE discipline_id = :discipline_id';
    $s = $pdo->prepare($sql);

    $s->bindValue(':discipline_id', $discipline_id);
    $s->bindValue(':discipline_name', $discipline_name);
    $s->execute(); 
  }
  catch (PDOException $e)
  {
    $error = 'Error updating discipline.';
    include $path . '_includes/error.html.php';
    exit();
  }
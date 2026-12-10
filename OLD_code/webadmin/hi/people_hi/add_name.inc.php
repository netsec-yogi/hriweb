<?php 
  //add hindi name
  try
  {
    $sql = 'UPDATE people SET
		first_name_hi = :first_name_hi,
		middle_name_hi = :middle_name_hi,
		last_name_hi = :last_name_hi
	   WHERE id = :id';
    $s = $pdo->prepare($sql);
    $s->bindValue(':id', $id);
    $s->bindValue(':first_name_hi', $first_name_hi);
    $s->bindValue(':middle_name_hi', $middle_name_hi);
    $s->bindValue(':last_name_hi', $last_name_hi);
    $s->execute();
  }
  catch (PDOException $e)
  {
    $error = 'Error adding details in people table.';
    include $path . '_includes/error.html.php';
    exit();
  }

<?php 
  try
  {
    $sql = 'INSERT INTO people SET
        id = :id,
        first_name = :first_name,
        middle_name = :middle_name,
        last_name = :last_name,
        gender = :gender';

    $s = $pdo->prepare($sql);
    $s->bindValue(':id', $id);
    $s->bindValue(':first_name', $first_name);
    $s->bindValue(':middle_name', $middle_name);
    $s->bindValue(':last_name', $last_name);
    if ($gender == 'm') 
    { 
      $s->bindValue(':gender', 'm'); 
    } else { 
      $s->bindValue(':gender', 'f');
    }
    
    $s->execute();
  }
  catch (PDOException $e)
  {
    $error = 'Error adding details in people table.';
    include $path . '_includes/error.html.php';
    exit();
  }

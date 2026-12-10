<?php 
    try
    {
      //update people table
       $sql = 'UPDATE people SET 
          first_name = :first_name, 
          middle_name = :middle_name, 
          last_name = :last_name, 
          gender = :gender
          WHERE id = :id';
      $s = $pdo->prepare($sql);

      $s->bindValue(':id', $id);
      $s->bindValue(':first_name', $first_name);
      $s->bindValue(':middle_name', $middle_name);
      $s->bindValue(':last_name', $last_name);
      
      if ($_POST['gender'] == 'm') 
      { 
        $s->bindValue(':gender', 'm'); 
      } else { 
        $s->bindValue(':gender', 'f');
      }
      $s->execute(); 
    }
    catch (PDOException $e)
    {
      $error = 'Error updating people.';
      include $path . '_includes/error.html.php';
      exit();
    }

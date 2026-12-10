<?php 
  //insert into users table if needed
  if (isset($_POST['designation']))
  {

    foreach ($_POST['designation'] as $key => $value) 
    {
      //check the designation_parent
      try 
      {
        $sql = "SELECT designation_parent, designation_id 
                FROM designation 
                WHERE designation_id = :designation";

        $s = $pdo->prepare($sql);
        $s->bindValue(':designation', $value);
        $s->execute();
      }
      catch (PDOException $e) 
      {
        $error = 'Error fetching the designation parent for the selected designation.';
        include $path . '_includes/error.html.php';
        exit();
      }
      $row =$s->fetch();

      $designation_parent = $row['designation_parent'];
      $designation_id = $row['designation_id'];
      $role_id = 'Profile Publication Editor';

      if ($designation_parent == 'Graduate Students' || $designation_parent == 'Faculty' || 
            $designation_parent == 'Faculty' || $designation_parent == 'Visiting Faculty' ||
          $designation_parent == 'Postdoctoral Fellows & Visiting Scientists') 
      {
        //check whether a role is assigned
        try 
        {
          $sql = "SELECT people_id, email
                FROM users
                WHERE (people_id = :id AND email = :email)";

          $s = $pdo->prepare($sql);
          $s->bindValue(':id', $_POST['id']);
          $s->bindValue(':email', $_POST['email']);
          $s->execute();
          $count = $s->rowCount();
        }
        catch (PDOException $e) 
        {
          $error = 'Error fetching existing user.';
          include $path . '_includes/error.html.php';
          exit();
        }

        if ($count == 0 && $_POST['mem_status'] == 1)
        {   
          //to insert into users table
          try 
          {
            $id = $_POST['id'];
            $email = $_POST['email'];
            $s = add_user($id, $email);
          }
          catch (PDOException $e) 
          {
            $error = 'Error adding deatils into users table.' . $e->getMessage();
            include $path . '_includes/error.html.php';
            exit();
          }

          //assign role to edit his/her own list of publications
          try
          {
            $s = add_userrole($id, $role_id);
          }
          catch (PDOException $e)
          {
            $error = 'Error inserting userrole.';
            include $path . '_includes/error.html.php';
            exit();
          }
        }
        elseif ($count > 0 && $_POST['mem_status'] !=1 && $_POST['mem_status'] != 3) 
        {
          //if the status is not current or 'on lien', remove the access of the user
          // Delete role assignments for this user
          try
          {
            $sql = "DELETE FROM userrole WHERE people_id = :people_id";
            $s = $pdo->prepare($sql);
            $s->bindValue(':people_id', $_POST['id']);
            $s->execute();
          }
          catch (PDOException $e)
          {
            $error = 'Error removing user from roles.';
            include $path . '_includes/error.html.php';
            exit();
          }
          // Delete the user
          try
          {
            $sql = "DELETE FROM users WHERE people_id = :people_id";
            $s = $pdo->prepare($sql);
            $s->bindValue(':people_id', $_POST['id']);
            $s->execute();
          }
          catch (PDOException $e)
          {
            $error = 'Error deleting user.';
            include $path . '_includes/error.html.php';
            exit();
          }
        }
      }
    }
  }
  

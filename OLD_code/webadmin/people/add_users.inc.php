<?php 
  if (isset($_POST['designation']) && $_POST['mem_status'] == 1)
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

      if ($designation_parent == 'Graduate Students' or 
            $designation_parent == 'Faculty' or 
            $designation_parent == 'Visiting Faculty' or
            $designation_parent == 'Postdoctoral Fellows & Visiting Scientists') 
      {
        
       //to insert into users table
        try 
        {
          $s = add_user($people_id, $email);
        }
        catch (PDOException $e) 
        {
          $error = 'Error adding deatils into users table.';
          include $path . '_includes/error.html.php';
          exit();
        }

        //assign role to edit his/her own list of publications
        try
        {
          $s = add_userrole($people_id, $role_id);
        }
        catch (PDOException $e)
        {
          $error = 'Error inserting userrole.' . $e->getMessage();
          include $path . '_includes/error.html.php';
          exit();
        }
      }
    }
  }

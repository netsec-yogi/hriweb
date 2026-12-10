<?php  
  try 
    {
      $s = get_current_members_en_hi();
    }
    catch (PDOException $e)
    {
      $error = 'Error fetching data from the database!';
      include $path . '_includes/error.html.php';
      exit();
    }

    foreach ($s as $row)
    {
      $members[] = array(
        'id' => $row['id'], 
        'first_name' => $row['first_name'], 
        'middle_name' => $row['middle_name'], 
        'last_name' => $row['last_name'], 
        'first_name_hi' => $row['first_name_hi'],
        'middle_name_hi' => $row['middle_name_hi'],
        'last_name_hi' => $row['last_name_hi']);
    }


  include 'people.html.php';

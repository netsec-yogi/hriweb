<?php
    //Build the list of subgroups
    try 
    {
      $s = get_subgps();
    }
    catch (PDOException $e) 
    {
      $error = 'Error fetching list of math and phy subgroups.';
      include $path . '_includes/error.html.php';
      exit();
    }

   

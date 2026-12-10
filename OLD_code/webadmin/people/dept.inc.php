<?php
	// Build the list of disciplines/departments
    try
    {
      $s = get_all_discipline();
    }
    catch (PDOException $e)
    {
      $error = 'Error fetching list of disciplines/departments.';
      include $path . '_includes/error.html.php';
      exit();
    }

<?php
	// Build the list of designations
    try
    {
      $s = get_designation();
    }
    catch (PDOException $e)
    {
      $error = 'Error fetching list of designations.';
      include $path . '_includes/error.html.php';
      exit();
    }

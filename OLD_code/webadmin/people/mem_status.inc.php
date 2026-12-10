<?php
	// Build the list of member status
    try
    {
      $s = get_mem_status();
    }
    catch (PDOException $e)
    {
      $error = "Error fetching list of member's status.";
      include 'error.html.php';
      exit();
    }
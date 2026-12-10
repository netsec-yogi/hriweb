<?php 
	try 
	{
		$tender_id = $_POST['tender_id'];
	  $s = edit_tender($tender_id);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching the details of the selected tender document.' . $e->getMessage();
		include $path . '_includes/error.html.php';
		exit();
	}

	$row = $s->fetch();

	$tender_id = $row['tender_id'];
	$ref_no = $row['ref_no'];
	$tender_content = $row['tender_content'];
	$file_path = $row['file_path']; 
	$file_data = $row['file_data'];
	/*$tender_sub_date = date('Y-m-d H:i:s', strtotime($row['tender_sub_date'])); 
	$tender_open_date = date('Y-m-d H:i:s', strtotime($row['tender_open_date']));
	$tender_ext_sub_date = date('Y-m-d H:i:s', strtotime($row['tender_ext_sub_date']));
	$tender_ext_date = date('Y-m-d H:i:s', strtotime($row['tender_ext_date']));*/
	$tender_sub_date = $row['tender_sub_date']; 
	$tender_sub_time = $row['tender_sub_time'];
	$tender_open_date = $row['tender_open_date'];
	$tender_open_time = $row['tender_open_time'];
	$tender_ext_sub_date = $row['tender_ext_sub_date'];
	$tender_ext_sub_time = $row['tender_ext_sub_time'];
	$tender_ext_date = $row['tender_ext_date'];
	$tender_ext_time = $row['tender_ext_time'];
	$tender_category = $row['tender_category'];
	$last_updated = $row['last_updated'];
	$visibility = $row['visibility'];
	$current_archive = $row['current_archive'];


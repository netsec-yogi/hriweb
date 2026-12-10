<?php 
	/**
	 * First delete the entry in pub_authors_link table and then 
	 * delete the details relevant to the selected publication_id in the
	 * publications table
	 */
	// to delete the entry of authors for the selected publication
	try 
	{
		$s = delete_pub_authors_link($publication_id);
	}
	catch (PDOException $e) 
	{
		$error = 'Error deleting the details of authos of the selected publication.';
		include $path . '_includes/error.html.php';
		exit();
	}

	//delete other details of the selected publication
	try 
	{
		$s = delete_publication($publication_id);
	}
	catch (PDOException $e) 
	{
		$error = 'Error deleting the details other than authors of the selected publication.';
		include $path . '_includes/error.html.php';
		exit();
	}
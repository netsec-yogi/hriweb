<?php 
	//update tender
	try 
	{
		$sql = 'UPDATE tenders SET
							ref_no = :ref_no, 
							tender_category = :tender_category,
							tender_content = :tender_content, 
							tender_sub_date = :tender_sub_date,
							tender_sub_time = :tender_sub_time, 
							tender_open_date = :tender_open_date,
							tender_open_time = :tender_open_time,
							tender_ext_sub_date = :tender_ext_sub_date,
							tender_ext_sub_time = :tender_ext_sub_time,
							tender_ext_date = :tender_ext_date, 
							tender_ext_time = :tender_ext_time,
							current_archive = :current_archive,
							uploaded_by = :uploaded_by,
							visibility = :visibility,
							last_updated = NOW() 
					WHERE tender_id = :tender_id';

		$s = $pdo->prepare($sql);
		$s->bindValue(':tender_id', $tender_id);
		$s->bindValue(':tender_category', $tender_category);
    $s->bindValue(':ref_no', $ref_no);
    $s->bindValue(':tender_content', $tender_content);

    $s->bindValue(':tender_sub_date', $tender_sub_date);
    $s->bindValue(':tender_sub_time', $tender_sub_time);

    $s->bindValue(':tender_open_date', $tender_open_date);
    $s->bindValue(':tender_open_time', $tender_open_time);

    $s->bindValue(':tender_ext_sub_date', $tender_ext_sub_date);
    $s->bindValue(':tender_ext_sub_time', $tender_ext_sub_time);

    $s->bindValue(':tender_ext_date', $tender_ext_date);
    $s->bindValue(':tender_ext_time', $tender_ext_time);

    $s->bindValue(':current_archive', $current_archive);
    $s->bindValue(':uploaded_by', $uploaded_by);
    $s->bindValue(':visibility', $visibility);

    $s->execute();
	}
	catch (PDOException $e) 
	{
		$error = 'Error updating the selected tender.' . $e->getMessage();
		include $path . '_includes/error.html.php';
		exit();
	}

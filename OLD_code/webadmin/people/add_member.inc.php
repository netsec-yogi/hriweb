<?php  
	//inser values in people table
	try
  {
    $sql = 'INSERT INTO people SET
        id = :id,
        first_name = :first_name,
        middle_name = :middle_name,
        last_name = :last_name,
        gender = :gender,
        research_area = :research_area, 
        interest_area = :interest_area,
        email = :email,
        email2 = :email2,
        phone_off1 = :phone_off1,
        phone_off2 = :phone_off2,
        phone_res1 = :phone_res1,
        phone_res2 = :phone_res2,
        fax = :fax,
        room_no = :room_no,
        personal_site = :personal_site, 
        last_updated = NOW()';
       // mem_status_id = :mem_status_id';
    $s = $pdo->prepare($sql);
    $s->bindValue(':id', $id);
    $s->bindValue(':first_name', $first_name);
    $s->bindValue(':middle_name', $middle_name);
    $s->bindValue(':last_name', $last_name);
    if ($_POST['gender'] == 'm') 
    { 
      $s->bindValue(':gender', 'm'); 
    } else { 
      $s->bindValue(':gender', 'f');
    }
    $s->bindValue(':research_area', $research_area); 
    $s->bindValue(':interest_area', $interest_area);
    $s->bindValue(':email', $email);
    $s->bindValue(':email2', $email2);
    $s->bindValue(':phone_off1', $phone_off1);
    $s->bindValue(':phone_off2', $phone_off2);
    $s->bindValue(':phone_res1', $phone_res1);
    $s->bindValue(':phone_res2', $phone_res2);
    $s->bindValue(':fax', $fax);
    $s->bindValue(':room_no', $room_no);
   // $s->bindValue(':mem_status_id', $_POST['mem_status']);
    $s->bindValue(':personal_site', $_POST['personal_site']);
    
    if ($_POST['personal_site'] == 'yes') 
    { 
      $s->bindValue(':personal_site', 'yes'); 
    } else { 
      $s->bindValue(':personal_site', 'no');
    }
    $s->execute();
  }
  catch (PDOException $e)
  {
    $error = 'Error adding details in people table.';
    include $path . '_includes/error.html.php';
    exit();
  }

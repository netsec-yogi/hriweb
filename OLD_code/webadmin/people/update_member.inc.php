<?php 
	//update people table
	try
  {
    //update people table
     $sql = 'UPDATE people SET 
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
        last_updated = NOW() 
        WHERE id = :id';
    $s = $pdo->prepare($sql);

    $s->bindValue(':id', $id);
    $s->bindValue(':first_name', $first_name);
    $s->bindValue(':middle_name', $middle_name);
    $s->bindValue(':last_name', $last_name);
    $s->bindValue(':gender', $gender);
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
    // $s->bindValue(':mem_status_id', $mem_status); 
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
      $error = 'Error updating people.';
      include $path . '_includes/error.html.php';
      exit();
    }


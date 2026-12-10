<?php 
	//fetech the talk
   try 
  {
    $id = $_POST['id'];
    $s = get_talk($id, $talk_category_id);
  }
  catch (PDOException $e) 
  {
    $error = 'Error fetching details of the talk. ' . $e->getMessage();
    include $path . '_includes/error.html.php';
    exit();
  }

  $row = $s->fetch();
  $talk_title = $row['title'];
  $talk_title_hi = $row['title_hi'];
  $speaker_id = $row['speaker_id'];
  $speaker_name = $row['speaker'];
  $aff_id = $row['aff_id'];
  $affilitaion_name = $row['affiliation'];
  date_default_timezone_set('Asia/Kolkata');
  $day = date('Y-m-d', strtotime($row['day'])); //convert date to 'Y-m-d' format to display in html5 input form courtesy: http://stackoverflow.com/questions/13557838/convert-mysql-date-value-to-html5-date
  $talk_time = $row['talk_time'];
  $tentative_year = $row['tentative_year'];
  $discipline_id = $row['dept'];
  $subgp_id = $row['subgps'];

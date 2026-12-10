<?php 
  
  $path = "/var/www/htdocs/";

  include_once $path . '_includes/magicquotes.inc.php';
  //connect to the database
  include $path . '_includes/db.inc.php';
  //display
  try {
	$sql = "SELECT mem_temp.id, mem_temp.fname_hi, mem_temp.mname_hi, mem_temp.lname, mem_temp.lname_hi, mem_temp.desig, mem_temp.desig_hi, mem_temp.dept,      
              mem_temp.dept_hi, mem_email.email, mem_email.email2, 
              people.research_area, people.personal_site, people.mem_status_id, 
              room_nos.room_no, telephone.phone_off1, telephone.phone_off2, telephone.phone_res1, telephone.phone_res2 
          FROM people 
          INNER JOIN mem_email ON people.id = mem_email.people_id 
          INNER JOIN telephone ON people.id = telephone.people_id  
          INNER JOIN room_nos ON people.id = room_nos.people_id
          LEFT OUTER JOIN  
            (SELECT mem_desig_discipline.people_id AS id, 
                  people.first_name_hi AS fname_hi, 
                  people.middle_name_hi As mname_hi, 
                  people.last_name AS lname,
                  people.last_name_hi AS lname_hi, 
                  GROUP_CONCAT(DISTINCT designation.designation_name 
                    SEPARATOR ' and ') AS desig, 
                  GROUP_CONCAT(DISTINCT designation.designation_name_hi 
                    SEPARATOR ' and ') AS desig_hi, 
                  GROUP_CONCAT(DISTINCT discipline.discipline_name 
                    SEPARATOR ' ') AS dept, 
                  GROUP_CONCAT(DISTINCT discipline.discipline_name_hi 
                    SEPARATOR ' ') AS dept_hi
              FROM mem_desig_discipline 
              LEFT JOIN people ON people.id = mem_desig_discipline.people_id
              INNER JOIN designation ON 
                designation.designation_id = mem_desig_discipline.designation_id
              INNER JOIN discipline ON 
                discipline.discipline_id = mem_desig_discipline.discipline_id
              GROUP BY people.id, people.last_name) AS mem_temp 
          ON mem_temp.id = people.id WHERE dept= 'MATHEMATICS' AND 
          (people.mem_status_id =1 OR people.mem_status_id = 3) 
          ORDER BY mem_temp.lname ASC";
	$result = $pdo->query($sql); 
} catch (PDOException $e) {
   $error = 'Error fetching names: ' . $e->getMessage();
	include $path . '_includes/error.html.php';
	exit();
} 
foreach ($result as $row) {
	$names[] = array(
		'id' => $row['id'],
		'fname_hi' => $row['fname_hi'], 
		'mname_hi' => $row['mname_hi'], 
		'lname' => $row['lname'], 
    'lname_hi' => $row['lname_hi'], 
		//'fullname' => $row['fullname'],
		'research_area' => $row['research_area'],
		'desig' => $row['desig'], 
    'desig_hi' => $row['desig_hi'], 
		'dept' => $row['dept'], 
    'dept_hi' => $row['dept_hi'],
		'room_no' => $row['room_no'], 
		'phone_off1' => $row['phone_off1'],
		'phone_off2' => $row['phone_off2'],
		'phone_res1' => $row['phone_res1'], 
		'phone_res2' => $row['phone_res2'], 
		'email' => $row['email'], 
		'email2' => $row['email2'],
		'personal_site' => $row['personal_site']);
}

$h1 = "गणित के सहयोगियों";
include $path . 'people/template/people.hi.html.php';


?>


<?php 
	
	$path = '/var/www/responsive/';
	include_once $path . '_includes/magicquotes.inc.php'; 
	include_once $path . '_includes/helpers.inc.php';
	//connect to the database
	include $path . '_includes/db.inc.php';
	
	//fetch math fac
	try 
	{
		$sql = "SELECT CONCAT_WS(' ', people.first_name, people.middle_name, people.last_name) AS name, 
		     mem_email.email, mem_email.email2, room_nos.room_no AS room_no, 
		     telephone.phone_off1, telephone.phone_off2, telephone.phone_res1, telephone.phone_res2, telephone.fax AS fax
        		FROM people 
			INNER JOIN telephone ON telephone.people_id = people.id
			INNER JOIN room_nos ON room_nos.people_id = people.id 
			INNER JOIN mem_email ON mem_email.people_id = people.id 
			LEFT OUTER JOIN 
			     (SELECT people_id AS id, 
			     	     GROUP_CONCAT(DISTINCT designation.designation_name SEPARATOR ' and ') AS desig, 
			     	     GROUP_CONCAT(DISTINCT discipline.discipline_name SEPARATOR ' ') As dept 
				     FROM mem_desig_discipline
				     INNER JOIN designation ON designation.designation_id = mem_desig_discipline.designation_id
				     INNER JOIN discipline ON discipline.discipline_id = mem_desig_discipline.discipline_id
				GROUP BY people_id) AS mem_temp
				      ON mem_temp.id = people.id
			WHERE (dept = 'Mathematics' AND (mem_status_id = 1 OR mem_status_id = 3) AND desig NOT LIKE 'JRF%' AND desig NOT LIKE'SRF%' AND desig NOT LIKE '%Post%' AND desig NOT LIKE '%Visit%' AND desig NOT LIKE '%NBHM%' AND desig NOT LIKE '%INSPIRE%')
      	       		 ORDER BY people.last_name ASC"; 
		$result = $pdo->query($sql);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching details of math fac';
		include $path . '_includes/error.html.php';
		exit();
	}

	foreach ($result as $row) 
	{
		$math_faculty[] = array(
			'name' => $row['name'], 
			'email' => $row['email'], 
			'email2' => $row['email2'], 
			'room_no' => $row['room_no'], 
			'phone_off1' => $row['phone_off1'], 
			'phone_off2' => $row['phone_off2'], 
			'phone_res1' => $row['phone_res1'], 
			'phone_res2' => $row['phone_res2'], 
			'fax' => $row['fax']);
	}
	include 'math_fac.html.php';

	//fetch math visiting fac
	try 
	{
		$sql = "SELECT CONCAT_WS(' ', people.first_name, people.middle_name, people.last_name) AS name, 
							mem_email.email, mem_email.email2, room_nos.room_no AS room_no, 
							telephone.phone_off1, telephone.phone_off2, telephone.phone_res1, telephone.phone_res2, telephone.fax AS fax
        		
						FROM people 
						INNER JOIN telephone ON telephone.people_id = people.id
						INNER JOIN room_nos ON room_nos.people_id = people.id 
						INNER JOIN mem_email ON mem_email.people_id = people.id 
						LEFT OUTER JOIN 
							(SELECT people_id AS id, 
						        	GROUP_CONCAT(DISTINCT designation.designation_name SEPARATOR ' and ') AS desig, 
						                GROUP_CONCAT(DISTINCT discipline.discipline_name SEPARATOR ' ') As dept 
						         FROM mem_desig_discipline
						         INNER JOIN designation ON designation.designation_id = mem_desig_discipline.designation_id
						         INNER JOIN discipline ON discipline.discipline_id = mem_desig_discipline.discipline_id
						         GROUP BY people_id) AS mem_temp
						ON mem_temp.id = people.id
						WHERE (dept = 'Mathematics' AND (mem_status_id = 1 OR mem_status_id = 3) AND 
							(desig LIKE '%Visiting P%' OR desig LIKE '%INSPIRE F%')) 
							ORDER BY people.last_name ASC"; 
		$result = $pdo->query($sql);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching details of math visiting fac';
		include $path . '_includes/error.html.php';
		exit();
	}

	foreach ($result as $row) 
	{
		$math_visit_faculty[] = array(
			'name' => $row['name'], 
			'email' => $row['email'], 
			'email2' => $row['email2'], 
			'room_no' => $row['room_no'], 
			'phone_off1' => $row['phone_off1'], 
			'phone_off2' => $row['phone_off2'], 
			'phone_res1' => $row['phone_res1'], 
			'phone_res2' => $row['phone_res2'], 
			'fax' => $row['fax']);
	}
	include 'math_visit_fac.html.php';

	//fetch math postdoc
	try 
	{
		$sql = "SELECT CONCAT_WS(' ', people.first_name, people.middle_name, people.last_name) AS name, 
							mem_email.email, mem_email.email2, room_nos.room_no AS room_no, 
							telephone.phone_off1, telephone.phone_off2, telephone.phone_res1, telephone.phone_res2, telephone.fax AS fax
        		
						FROM people 
						INNER JOIN telephone ON telephone.people_id = people.id
						INNER JOIN room_nos ON room_nos.people_id = people.id 
						INNER JOIN mem_email ON mem_email.people_id = people.id 
						LEFT OUTER JOIN 
							(SELECT people_id AS id, 
						        	GROUP_CONCAT(DISTINCT designation.designation_name SEPARATOR ' and ') AS desig, 
						                GROUP_CONCAT(DISTINCT discipline.discipline_name SEPARATOR ' ') As dept 
						         FROM mem_desig_discipline
						         INNER JOIN designation ON designation.designation_id = mem_desig_discipline.designation_id
						         INNER JOIN discipline ON discipline.discipline_id = mem_desig_discipline.discipline_id
						         GROUP BY people_id) AS mem_temp
						ON mem_temp.id = people.id
						WHERE (dept = 'Mathematics' AND (mem_status_id = 1 OR mem_status_id = 3) AND 
							(desig LIKE '%Postdoc%' OR desig LIKE '%Visiting Scientist%')) 
							ORDER BY people.last_name ASC"; 
		$result = $pdo->query($sql);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching details of math postdoc and visiting scientists.';
		include $path . '_includes/error.html.php';
		exit();
	}

	foreach ($result as $row) 
	{
		$math_pdfs[] = array(
			'name' => $row['name'], 
			'email' => $row['email'], 
			'email2' => $row['email2'], 
			'room_no' => $row['room_no'], 
			'phone_off1' => $row['phone_off1'], 
			'phone_off2' => $row['phone_off2'], 
			'phone_res1' => $row['phone_res1'], 
			'phone_res2' => $row['phone_res2'], 
			'fax' => $row['fax']);
	}
	include 'math_pdf.html.php';

	//fetch math graduate students
	try 
	{
		$sql = "SELECT CONCAT_WS(' ', people.first_name, people.middle_name, people.last_name) AS name, 
							mem_email.email, mem_email.email2, room_nos.room_no AS room_no, 
							telephone.phone_off1, telephone.phone_off2, telephone.phone_res1, telephone.phone_res2, telephone.fax AS fax
        		
						FROM people 
						INNER JOIN telephone ON telephone.people_id = people.id
						INNER JOIN room_nos ON room_nos.people_id = people.id 
						INNER JOIN mem_email ON mem_email.people_id = people.id 
						LEFT OUTER JOIN 
							(SELECT people_id AS id, 
						        	GROUP_CONCAT(DISTINCT designation.designation_name SEPARATOR ' and ') AS desig, 
						                GROUP_CONCAT(DISTINCT discipline.discipline_name SEPARATOR ' ') As dept 
						         FROM mem_desig_discipline
						         INNER JOIN designation ON designation.designation_id = mem_desig_discipline.designation_id
						         INNER JOIN discipline ON discipline.discipline_id = mem_desig_discipline.discipline_id
						         GROUP BY people_id) AS mem_temp
						ON mem_temp.id = people.id
						WHERE (dept = 'Mathematics' AND (mem_status_id = 1 OR mem_status_id = 3) AND 
							(desig LIKE '%JRF%' OR desig LIKE '%SRF%')) 
							ORDER BY people.last_name ASC"; 
		$result = $pdo->query($sql);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching details of math graduate students.';
		include $path . '_includes/error.html.php';
		exit();
	}

	foreach ($result as $row) 
	{
		$math_gradstudents[] = array(
			'name' => $row['name'], 
			'email' => $row['email'], 
			'email2' => $row['email2'], 
			'room_no' => $row['room_no'], 
			'phone_off1' => $row['phone_off1'], 
			'phone_off2' => $row['phone_off2'], 
			'phone_res1' => $row['phone_res1'], 
			'phone_res2' => $row['phone_res2'], 
			'fax' => $row['fax']);
	}
	include 'math_gradstu.html.php';

	//fetch phy fac
	try 
	{
		$sql = "SELECT CONCAT_WS(' ', people.first_name, people.middle_name, people.last_name) AS name, 
							mem_email.email, mem_email.email2, room_nos.room_no AS room_no, 
							telephone.phone_off1, telephone.phone_off2, telephone.phone_res1, telephone.phone_res2, telephone.fax AS fax
        		
						FROM people 
						INNER JOIN telephone ON telephone.people_id = people.id
						INNER JOIN room_nos ON room_nos.people_id = people.id 
						INNER JOIN mem_email ON mem_email.people_id = people.id 
						LEFT OUTER JOIN 
							(SELECT people_id AS id, 
						        	GROUP_CONCAT(DISTINCT designation.designation_name SEPARATOR ' and ') AS desig, 
						                GROUP_CONCAT(DISTINCT discipline.discipline_name SEPARATOR ' ') As dept 
						         FROM mem_desig_discipline
						         INNER JOIN designation ON designation.designation_id = mem_desig_discipline.designation_id
						         INNER JOIN discipline ON discipline.discipline_id = mem_desig_discipline.discipline_id
						         GROUP BY people_id) AS mem_temp
						ON mem_temp.id = people.id
						WHERE (dept = 'Physics' AND (mem_status_id = 1 OR mem_status_id = 3) AND 
							desig NOT LIKE 'JRF%' AND desig NOT LIKE'SRF%' AND
										desig NOT LIKE '%Post%' AND desig NOT LIKE '%Visit%' AND desig NOT LIKE '%NBHM%' AND 
										desig NOT LIKE '%INSPIRE%')
						ORDER BY people.last_name ASC"; 
		$result = $pdo->query($sql);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching details of phy fac';
		include $path . '_includes/error.html.php';
		exit();
	}

	foreach ($result as $row) 
	{
		$phy_faculty[] = array(
			'name' => $row['name'], 
			'email' => $row['email'], 
			'email2' => $row['email2'], 
			'room_no' => $row['room_no'], 
			'phone_off1' => $row['phone_off1'], 
			'phone_off2' => $row['phone_off2'], 
			'phone_res1' => $row['phone_res1'], 
			'phone_res2' => $row['phone_res2'], 
			'fax' => $row['fax']);
	}
	include 'phy_fac.html.php'; 

	//fetch phy visiting fac
	try 
	{
		$sql = "SELECT CONCAT_WS(' ', people.first_name, people.middle_name, people.last_name) AS name, 
							mem_email.email, mem_email.email2, room_nos.room_no AS room_no, 
							telephone.phone_off1, telephone.phone_off2, telephone.phone_res1, telephone.phone_res2, telephone.fax AS fax
        		
						FROM people 
						INNER JOIN telephone ON telephone.people_id = people.id
						INNER JOIN room_nos ON room_nos.people_id = people.id 
						INNER JOIN mem_email ON mem_email.people_id = people.id 
						LEFT OUTER JOIN 
							(SELECT people_id AS id, 
						        	GROUP_CONCAT(DISTINCT designation.designation_name SEPARATOR ' and ') AS desig, 
						                GROUP_CONCAT(DISTINCT discipline.discipline_name SEPARATOR ' ') As dept 
						         FROM mem_desig_discipline
						         INNER JOIN designation ON designation.designation_id = mem_desig_discipline.designation_id
						         INNER JOIN discipline ON discipline.discipline_id = mem_desig_discipline.discipline_id
						         GROUP BY people_id) AS mem_temp
						ON mem_temp.id = people.id
						WHERE (dept = 'Physics' AND (mem_status_id = 1 OR mem_status_id = 3) AND 
							(desig LIKE '%Visiting P%' OR desig LIKE '%INSPIRE F%'))
						ORDER BY people.last_name ASC"; 
		$result = $pdo->query($sql);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching details of physics visiting fac';
		include $path . '_includes/error.html.php';
		exit();
	}

	foreach ($result as $row) 
	{
		$phy_visit_faculty[] = array(
			'name' => $row['name'], 
			'email' => $row['email'], 
			'email2' => $row['email2'], 
			'room_no' => $row['room_no'], 
			'phone_off1' => $row['phone_off1'], 
			'phone_off2' => $row['phone_off2'], 
			'phone_res1' => $row['phone_res1'], 
			'phone_res2' => $row['phone_res2'], 
			'fax' => $row['fax']);
	}
	include 'phy_visit_fac.html.php';

	//fetch phy postdoc
	try 
	{
		$sql = "SELECT CONCAT_WS(' ', people.first_name, people.middle_name, people.last_name) AS name, 
							mem_email.email, mem_email.email2, room_nos.room_no AS room_no, 
							telephone.phone_off1, telephone.phone_off2, telephone.phone_res1, telephone.phone_res2, telephone.fax AS fax
        		
						FROM people 
						INNER JOIN telephone ON telephone.people_id = people.id
						INNER JOIN room_nos ON room_nos.people_id = people.id 
						INNER JOIN mem_email ON mem_email.people_id = people.id 
						LEFT OUTER JOIN 
							(SELECT people_id AS id, 
						        	GROUP_CONCAT(DISTINCT designation.designation_name SEPARATOR ' and ') AS desig, 
						                GROUP_CONCAT(DISTINCT discipline.discipline_name SEPARATOR ' ') As dept 
						         FROM mem_desig_discipline
						         INNER JOIN designation ON designation.designation_id = mem_desig_discipline.designation_id
						         INNER JOIN discipline ON discipline.discipline_id = mem_desig_discipline.discipline_id
						         GROUP BY people_id) AS mem_temp
						ON mem_temp.id = people.id
						WHERE (dept = 'Physics' AND (mem_status_id = 1 OR mem_status_id = 3) AND 
							(desig LIKE '%Postdoc%' OR desig LIKE '%Visiting Scientist%')) 
							ORDER BY people.last_name ASC"; 
		$result = $pdo->query($sql);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching details of physics postdoc and visiting scientists';
		include $path . '_includes/error.html.php';
		exit();
	}

	foreach ($result as $row) 
	{
		$phy_pdfs[] = array(
			'name' => $row['name'], 
			'email' => $row['email'], 
			'email2' => $row['email2'], 
			'room_no' => $row['room_no'], 
			'phone_off1' => $row['phone_off1'], 
			'phone_off2' => $row['phone_off2'], 
			'phone_res1' => $row['phone_res1'], 
			'phone_res2' => $row['phone_res2'], 
			'fax' => $row['fax']);
	}
	include 'phy_pdf.html.php'; 

	//fetch phy graduate students
	try 
	{
		$sql = "SELECT CONCAT_WS(' ', people.first_name, people.middle_name, people.last_name) AS name, 
							mem_email.email, mem_email.email2, room_nos.room_no AS room_no, 
							telephone.phone_off1, telephone.phone_off2, telephone.phone_res1, telephone.phone_res2, telephone.fax AS fax
        		
						FROM people 
						INNER JOIN telephone ON telephone.people_id = people.id
						INNER JOIN room_nos ON room_nos.people_id = people.id 
						INNER JOIN mem_email ON mem_email.people_id = people.id 
						LEFT OUTER JOIN 
							(SELECT people_id AS id, 
						        	GROUP_CONCAT(DISTINCT designation.designation_name SEPARATOR ' and ') AS desig, 
						                GROUP_CONCAT(DISTINCT discipline.discipline_name SEPARATOR ' ') As dept 
						         FROM mem_desig_discipline
						         INNER JOIN designation ON designation.designation_id = mem_desig_discipline.designation_id
						         INNER JOIN discipline ON discipline.discipline_id = mem_desig_discipline.discipline_id
						         GROUP BY people_id) AS mem_temp
						ON mem_temp.id = people.id
						WHERE (dept = 'Physics' AND (mem_status_id = 1 OR mem_status_id = 3) AND 
							(desig LIKE '%JRF%' OR desig LIKE '%SRF%')) 
							ORDER BY people.last_name ASC"; 
		$result = $pdo->query($sql);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching details of physics graduate students.';
		include $path . '_includes/error.html.php';
		exit();
	}

	foreach ($result as $row) 
	{
		$phy_gradstudents[] = array(
			'name' => $row['name'], 
			'email' => $row['email'], 
			'email2' => $row['email2'], 
			'room_no' => $row['room_no'], 
			'phone_off1' => $row['phone_off1'], 
			'phone_off2' => $row['phone_off2'], 
			'phone_res1' => $row['phone_res1'], 
			'phone_res2' => $row['phone_res2'], 
			'fax' => $row['fax']);
	}
	include 'phy_gradstu.html.php';

	//Fetch the list of admin members

	try 
	{
		$sql = "SELECT CONCAT_WS(' ', people.first_name, people.middle_name, people.last_name) AS name, 
		       CONCAT_WS('', LOWER(TRIM(people.first_name)), LOWER(TRIM(people.middle_name)), LOWER(TRIM(people.last_name))) As name_lower,
							mem_email.email, mem_email.email2, room_nos.room_no AS room_no, 
							telephone.phone_off1, telephone.phone_off2, telephone.phone_res1, telephone.phone_res2, telephone.fax AS fax
        		
						FROM people 
						INNER JOIN telephone ON telephone.people_id = people.id
						INNER JOIN room_nos ON room_nos.people_id = people.id 
						INNER JOIN mem_email ON mem_email.people_id = people.id 
						LEFT OUTER JOIN 
							(SELECT people_id AS id, 
						        	GROUP_CONCAT(DISTINCT designation.designation_name SEPARATOR ' and ') AS desig, 
						          GROUP_CONCAT(DISTINCT discipline.discipline_name SEPARATOR ' ') As dept 
						         FROM mem_desig_discipline
						         INNER JOIN designation ON designation.designation_id = mem_desig_discipline.designation_id
						         INNER JOIN discipline ON discipline.discipline_id = mem_desig_discipline.discipline_id
						         GROUP BY people_id) AS mem_temp
						ON mem_temp.id = people.id
						WHERE ((dept != 'Mathematics' AND dept != 'Physics') AND (mem_status_id = 1 OR mem_status_id = 3)) 
							ORDER BY people.last_name ASC"; 
		$result = $pdo->query($sql);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching details of admin members.';
		include $path . '_includes/error.html.php';
		exit();
	}

	foreach ($result as $row) 
	{
		$admin_members[] = array(
			'name' => $row['name'], 
			'name_lower' => $row['name_lower'],
			'email' => $row['email'], 
			'email2' => $row['email2'], 
			'room_no' => $row['room_no'], 
			'phone_off1' => $row['phone_off1'], 
			'phone_off2' => $row['phone_off2'], 
			'phone_res1' => $row['phone_res1'], 
			'phone_res2' => $row['phone_res2'], 
			'fax' => $row['fax']);
	}
	include 'admin.html.php';

	//fetch other common services

	try 
	{
		$sql = "SELECT `common_service`, `telephone` 
						FROM common_services 
						WHERE `common_service` NOT LIKE '%H.R.I.%'";
		$result_common = $pdo->query($sql);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching the contact numbers of common services';
		include $path . '_includes/error.html.php';
		exit();
	}

	
	foreach ($result_common as $row) 
	{
		$common_services[] = array(
			'common_service' => $row['common_service'], 
			'telephone' => $row['telephone']);
	}
				
	 include 'common_services.html.php'; 	

	//fetch HRI direct numbers

	try 
	{
		
		$sql = "SELECT `common_service`, `telephone` 
						FROM common_services 
						WHERE `common_service` LIKE '%H.R.I.%'";

		$result = $pdo->query($sql); 

	} 
	catch (PDOException $e) 
	{
	  $error = 'Error fetching HRI direct numbers: ' . $e->getMessage();
		include $path . '_includes/error.html.php';
		exit();
	} 

	foreach ($result as $row) 
	{
		$hri_direct_nos[] = array(
			'common_service' => $row['common_service'], 
			'telephone' => $row['telephone']);
	}
	include 'hri_direct_nos.html.php';
	

?>

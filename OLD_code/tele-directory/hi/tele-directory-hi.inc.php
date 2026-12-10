<?php 
	include_once '/usr/src/_includes/magicquotes.inc.php'; 
	include_once '/usr/src/_includes/helpers.inc.php';
	include_once '/usr/src/_includes/functions.inc.php';
	require '/usr/src/lib/htmlpurifier-4.6.0/library/HTMLPurifier.auto.php';
	//connect to the database
	include '/usr/src/_includes/db.inc.php';

	$math_faculty = array();
	$math_visit_faculty = array();
	$math_pdfs = array();
	$math_gradstudents = array();
	$phy_faculty = array();
	$phy_visit_faculty = array();
	$phy_pdfs = array();
	$phy_gradstudents = array();
	$admin_members = array();
	$common_services = array();
	$hri_direct_nos = array();
	
	//fetch math fac
	try 
	{
		$dept = 'Mathematics';
		$desig_parent = 'Faculty';
		$s = get_academic_members_info_hi($dept, $desig_parent);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching details of math fac. ' . $e->getMessage();
		include $path . '_includes/error.html.php';
		exit();
	}

	if ($s->rowCount() > 0) 
	{
		foreach ($s as $row) 
		{
			$math_faculty[] = array(
				'name_hi' => $row['name_hi'], 
				'designation_hi' => $row['desig_hi'],
				'email' => $row['email'], 
				'email2' => $row['email2'], 
				'room_no' => $row['room_no'], 
				'phone_off1' => $row['phone_off1'], 
				'phone_off2' => $row['phone_off2'], 
				'phone_res1' => $row['phone_res1'], 
				'phone_res2' => $row['phone_res2'], 
				'fax' => $row['fax']);
		}
	}
	
	include 'math_fac_hi.html.php';

	//fetch math visiting fac
	try 
	{
		$dept = 'Mathematics';
		$desig_parent = 'Visiting Faculty';
		$s = get_academic_members_info_hi($dept, $desig_parent);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching details of math visiting fac';
		include $path . '_includes/error.html.php';
		exit();
	}

	if ($s->rowCount() > 0)
	{
		foreach ($s as $row) 
		{
			$math_visit_faculty[] = array(
				'name_hi' => $row['name_hi'], 
				'designation_hi' => $row['desig_hi'],
				'email' => $row['email'], 
				'email2' => $row['email2'], 
				'room_no' => $row['room_no'], 
				'phone_off1' => $row['phone_off1'], 
				'phone_off2' => $row['phone_off2'], 
				'phone_res1' => $row['phone_res1'], 
				'phone_res2' => $row['phone_res2'], 
				'fax' => $row['fax']);
		}
	}
	
	include 'math_visit_fac_hi.html.php';

	//fetch math postdoc
	try 
	{
		$dept = 'Mathematics';
		$desig_parent = 'Postdoctoral Fellows & Visiting Scientists';
		$s = get_academic_members_info_hi($dept, $desig_parent);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching details of math postdoc and visiting scientists.';
		include $path . '_includes/error.html.php';
		exit();
	}

	if ($s->rowCount() > 0) 
	{
		foreach ($s as $row) 
		{
			$math_pdfs[] = array(
				'name_hi' => $row['name_hi'], 
				'designation_hi' => $row['desig_hi'],
				'email' => $row['email'], 
				'email2' => $row['email2'], 
				'room_no' => $row['room_no'], 
				'phone_off1' => $row['phone_off1'], 
				'phone_off2' => $row['phone_off2'], 
				'phone_res1' => $row['phone_res1'], 
				'phone_res2' => $row['phone_res2'], 
				'fax' => $row['fax']);
		}
	}
	
	include 'math_pdf_hi.html.php';

	//fetch math graduate students
	try 
	{
		$dept = 'Mathematics';
		$desig_parent = 'Graduate Students';
		$s = get_academic_members_info_hi($dept, $desig_parent);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching details of math graduate students.';
		include $path . '_includes/error.html.php';
		exit();
	}

	if ($s->rowCount() > 0) 
	{
		foreach ($s as $row) 
		{
			$math_gradstudents[] = array(
			'name_hi' => $row['name_hi'], 
			'designation_hi' => $row['desig_hi'],
			'email' => $row['email'], 
			'email2' => $row['email2'], 
			'room_no' => $row['room_no'], 
			'phone_off1' => $row['phone_off1'], 
			'phone_off2' => $row['phone_off2'], 
			'phone_res1' => $row['phone_res1'], 
			'phone_res2' => $row['phone_res2'], 
			'fax' => $row['fax']);
		}
	}
		
	include 'math_gradstu_hi.html.php';

	//fetch phy fac
	try 
	{
		$dept = 'Physics';
		$desig_parent = 'Faculty';
		$s = get_academic_members_info_hi($dept, $desig_parent);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching details of phy fac';
		include $path . '_includes/error.html.php';
		exit();
	}

	if ($s->rowCount() > 0) 
	{
		foreach ($s as $row) 
		{
			$phy_faculty[] = array(
			'name_hi' => $row['name_hi'], 
			'designation_hi' => $row['desig_hi'],
			'email' => $row['email'], 
			'email2' => $row['email2'], 
			'room_no' => $row['room_no'], 
			'phone_off1' => $row['phone_off1'], 
			'phone_off2' => $row['phone_off2'], 
			'phone_res1' => $row['phone_res1'], 
			'phone_res2' => $row['phone_res2'], 
			'fax' => $row['fax']);
		}
	}
	
	include 'phy_fac_hi.html.php'; 

	//fetch phy visiting fac
	try 
	{
		$dept = 'Physics';
		$desig_parent = 'Visiting Faculty';
		$s = get_academic_members_info_hi($dept, $desig_parent);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching details of physics visiting fac';
		include $path . '_includes/error.html.php';
		exit();
	}

	if ($s->rowCount() > 0) 
	{
		foreach ($s as $row) 
		{
			$phy_visit_faculty[] = array(
				'name_hi' => $row['name_hi'],
				'designation_hi' => $row['desig_hi'], 
				'email' => $row['email'], 
				'email2' => $row['email2'], 
				'room_no' => $row['room_no'], 
				'phone_off1' => $row['phone_off1'], 
				'phone_off2' => $row['phone_off2'], 
				'phone_res1' => $row['phone_res1'], 
				'phone_res2' => $row['phone_res2'], 
				'fax' => $row['fax']);
		}
	}
	
	include 'phy_visit_fac_hi.html.php';

	//fetch phy postdoc
	try 
	{
		$dept = 'Physics';
		$desig_parent = 'Postdoctoral Fellows & Visiting scientists';
		$s = get_academic_members_info_hi($dept, $desig_parent);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching details of physics postdoc and visiting scientists';
		include $path . '_includes/error.html.php';
		exit();
	}

	if ($s->rowCount() > 0) 
	{
		foreach ($s as $row) 
		{
			$phy_pdfs[] = array(
			'name_hi' => $row['name_hi'], 
			'designation_hi' => $row['desig_hi'],
			'email' => $row['email'], 
			'email2' => $row['email2'], 
			'room_no' => $row['room_no'], 
			'phone_off1' => $row['phone_off1'], 
			'phone_off2' => $row['phone_off2'], 
			'phone_res1' => $row['phone_res1'], 
			'phone_res2' => $row['phone_res2'], 
			'fax' => $row['fax']);
		}
	}
	
	include 'phy_pdf_hi.html.php'; 

	//fetch phy graduate students
	try 
	{
		$dept = 'Physics';
		$desig_parent = 'Graduate Students';
		$s = get_academic_members_info_hi($dept, $desig_parent);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching details of physics graduate students.';
		include $path . '_includes/error.html.php';
		exit();
	}

	if ($s->rowCount() > 0) 
	{
		foreach ($s as $row) 
		{
			$phy_gradstudents[] = array(
			'name_hi' => $row['name_hi'], 
			'designation_hi' => $row['desig_hi'],
			'email' => $row['email'], 
			'email2' => $row['email2'], 
			'room_no' => $row['room_no'], 
			'phone_off1' => $row['phone_off1'], 
			'phone_off2' => $row['phone_off2'], 
			'phone_res1' => $row['phone_res1'], 
			'phone_res2' => $row['phone_res2'], 
			'fax' => $row['fax']);
		}
	}
	
	include 'phy_gradstu_hi.html.php';

	//Fetch the list of admin members

	try 
	{
		$desig_parent1 = 'Admin';
		$desig_parent2 = 'Scientific/Technical';
		$s = get_admin_info_hierarchy_hi($desig_parent1, $desig_parent2);
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching details of admin members. ';
		include $path . '_includes/error.html.php';
		exit();
	}

	if ($s->rowCount() > 0) 
	{
		foreach ($s as $row) 
		{
			$admin_members[] = array(
				'name_hi' => $row['name_hi'], 
				'name_lower' => $row['name_lower'],
				'designation_hi' => $row['desig'],
				'email' => $row['email'], 
				'email2' => $row['email2'], 
				'room_no' => $row['room_no'], 
				'phone_off1' => $row['phone_off1'], 
				'phone_off2' => $row['phone_off2'], 
				'phone_res1' => $row['phone_res1'], 
				'phone_res2' => $row['phone_res2'], 
				'fax' => $row['fax']);
		}
	}
	
	include 'admin_hi.html.php';

	//fetch other common services

	try 
	{
		$s = get_common_services_hi();
	}
	catch (PDOException $e) 
	{
		$error = 'Error fetching the contact numbers of common services';
		include $path . '_includes/error.html.php';
		exit();
	}

	if ($s->rowCount() > 0) 
	{
		foreach ($s as $row) 
		{
			$common_services[] = array(
			'common_service' => $row['common_service_hi'], 
			'telephone' => $row['telephone']);
		}
	}
					
	include 'common_services_hi.html.php'; 	

	//fetch HRI direct numbers

	try 
	{
		
		$s = get_direct_numbers_hi();
	} 
	catch (PDOException $e) 
	{
	  $error = 'Error fetching HRI direct numbers: ';
		include $path . '_includes/error.html.php';
		exit();
	} 

	if ($s->rowCount() > 0) 
	{
		foreach ($s as $row) 
		{
			$hri_direct_nos[] = array(
				'common_service' => $row['common_service_hi'], 
				'telephone' => $row['telephone']);
		}
	}
		
	include 'hri_direct_nos_hi.html.php';


?>

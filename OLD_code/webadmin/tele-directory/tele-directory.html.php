<?php  
	$pagetitle = 'Manage Telephone Directory: (Only HRI Direct/EPABX/Fax Numbers and Common Services)' ;
	include $path . 'includes/head-admin-responsive.html.php'; 
?>	
<div class="container">
	<div class="content group">
		<div class="main">
			<p><a href="../">Return to HRI CMS Home</a></p>
			<h1>Manage Telephone Directory: (Only HRI Direct/EPABX/Fax Numbers and Common Services)</h1>
			 <?php foreach ($user as $username): ?>
						<h2>Name: <span class="FontColor3"><?php htmlout($username['name']); ?></span></h2> 
					
						
					<p>Click on one of the following links to edit/update the details:</p>
					<ol>		
						<li><a href="hri-numbers/">Manage HRI Direct/EPABX/Fax Numbers</a></li>
						<li><a href="common-services/">Manage Common Services</a></li>
					</ol>

					<?php endforeach; ?>
													
				</div><!--End of .main -->
				
			</div><!--End of .content, .group -->
			
		</div><!--End of .container -->
		<?php include $path . 'includes/footer-cms2.html.php'; ?>
		

	</body>
</html>

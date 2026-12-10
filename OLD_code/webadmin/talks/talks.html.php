<?php  
	$pagetitle = 'Manage talks' ;
	include $path . 'includes/head-admin-responsive.html.php'; 
?>	
<div class="container">
	<div class="content group">
				<div class="main">
					<p><a href="../">Return to HRI CMS Home</a></p>
					<h1>Manage Talks</h1>
					 <?php foreach ($user as $username): ?>
						<h2>Name: <?php htmlout($username['name']); ?></h2> 
					
						
					<p>Click on one of the following links to edit/update the details:</p>
					<ol>		
						<li><a href="colloquia/">Manage Colloquia</a></li>						
						<li><a href="harish-chandra/">Manage HRI Harish-Chandra 
Lectures</a></li>
						<li><a href="triveni/">Manage HRI Triveni Lectures</a></li>
						<li><a href="mehta/">Manage HRI Mehta Lectures</a></li>
						<li><a href="foundation-day/">Manage HRI Foundation Day 
Lectures</a></li>
						<li><a href="seminars/">Manage Seminars</a></li>
					</ol>

					<?php endforeach; ?>
													
				</div><!--End of .main -->
				
			</div><!--End of .content, .group -->
			
		</div><!--End of .container -->
		<?php include $path . 'includes/footer-cms2.html.php'; ?>
		

	</body>
</html>

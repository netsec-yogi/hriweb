<?php  
	include $path . 'includes/head-admin-responsive.html.php'; 

?>	
<div class="container">
	<div class="content group">
				<div class="main">
					<h1>Manage Talks</h1>
					<?php foreach ($user as $username): ?>
						<h2>Name: <?php htmlout($username['name']); ?></h2>
					
					<p>Click on one of the following links to edit/update the details:</p>
					<ol>	
						<li><a href="hri/">Manage HRI Seminars</a></li>	
						<li><a href="mathematics/">Manage Mathematics Seminars</a></li>
						<li><a href="physics/">Manage Physics Seminars</a></li>
						<li><a href="astro/">Manage Astro Seminars</a></li>
						<li><a href="condmat/">Manage Condmat Seminars</a></li>
						<li><a href="strings/">Manage Strings Seminars</a></li>
						<li><a href="neutrino/">Manage Neutrino Seminars</a></li>
						<li><a href="pheno/">Manage Phenomenology Seminars</a></li>
						<li><a href="qic/">Manage QIC Seminars</a></li>
					</ol>

					<?php endforeach; ?>
													
				</div><!--End of .main -->
				
			</div><!--End of .content, .group -->
			
		</div><!--End of .container -->
		<?php include $path . 'includes/footer-cms2.html.php'; ?>
		

	</body>
</html>

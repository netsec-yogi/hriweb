<?php 
	$path = '/var/www/htdocs/'; 
	$pagetitle = 'Access Denied'; 
	include $path . 'includes/head-admin-responsive.html.php';
?>

			<div class="content group">
				<div class="main">
					<h1>Access Denied</h1>
					<p><?php htmlout($error); ?></p>
				</div><!--End of .main -->
			</div><!--End of .content, .group -->
			
		</div><!--End of .container -->
			<?php include $path . 'includes/footer-cms.html.php'; ?>
		</div><!--End of .foot -->

	</body>
</html>

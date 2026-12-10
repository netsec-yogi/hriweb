<?php 
	$pagetitle = 'PHP Error';
	include $path . 'includes/head-admin-responsive.html.php'; 
?>
		<div class="container">
    <div id="content"  class="content row row-padding group">
    
      <div class="main">
			<div class="error-box">
				<p>
					<?php echo $error; ?>
				</p>
			</div>
			</div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->
  <?php include $path . 'includes/footer-cms.html.php'; ?>
  
  
  </body>
</html>

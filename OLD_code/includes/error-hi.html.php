<?php 
	$path = '/var/www/responsive/'; 
	$pagetitle = 'Script Error'; 
	include $path . 'includes/header-hi-new.html.php';
?>
		<div class="container">
			<div class="content group">
				<div class="main">
					<p><?php echo $error; ?></p>
				</div><!--End of .main -->
			</div><!--End of .content, .group -->
		</div> <!--End of .container -->
			
		</div><!--End of .container -->
		<!-- <div class="container"> -->
    <footer class="group">
      <div class="foot">
        <?php include $path . 'includes/foot-nav-hi.html.php'; ?>
      </div> <!-- end .foot -->
      <div class="row row-padding foot-note">
        <!-- <div class="feature">
          <div class="feature-col">  -->
          <div class="cols3">
    	     <?php 
    	      //include.php
            $file = __FILE__;
            $lastmod = date("M d, Y @ h:ia", filemtime($file));
            echo "अंतिम अद्यतन: " . $lastmod;
    	     ?>
        </div> <!--End of .cols3 -->  

   
    	  <?php include $path . 'includes/footer-hi.html.php'; ?> 
 <!--  </div> --><!--End of .container --> 

	</body>
</html>

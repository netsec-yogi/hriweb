<?php 
  $path = getcwd() . '/../../../';
  $pagetitle = 'Faculty Positions in Mathematics at HRI';

  include $path . 'includes/head-responsive.html.php'; 
?>
<div class="container">
   <div id="content" class="row row-padding content group">
    <div class="main">
     <!-- <div class="slideshow"> -->
        <!--<div id="slider">-->
		<?php //include $path . 'includes/slideshow.html.php'; ?>	
   
 	 <?php include 'fac-positions.html.php'; ?>	   
     
     		
    </div><!-- end .main -->
    
   </div><!-- end .content -->
</div><!--End of .container -->

<!--<div class="container">-->
    <footer class="group">
      <div class="foot">
        <?php include $path . 'includes/foot-nav.html.php'; ?>
      </div> <!-- end .foot -->
      <div class="row row-padding foot-note">
        <!-- <div class="feature">
          <div class="feature-col">  -->
          <div class="cols3">
    	       <?php 
    	             //include.php
            $file = __FILE__;
            $lastmod = date("M d, Y @ h:ia", filemtime($file));
 //           echo "Last updated: " . $lastmod;
              echo "Last updated: " . date('d-m-Y');
    	         ?>
        </div> <!--End of .cols3 -->  

   
	  <?php include $path . 'includes/footer.html.php'; ?> 
  </div><!--End of .container -->  

  
  <script src="/responsive/js/responsive-nav.js" type="text/javascript"></script>
  <script src="/responsive/js/responsiveTabs.min.js"></script> 
  <script src="/responsive/js/hri.jquery.js" type="text/javascript"></script>
   
 </body>
</html>


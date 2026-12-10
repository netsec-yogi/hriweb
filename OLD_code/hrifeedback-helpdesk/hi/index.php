<?php 
  $path = getcwd() . '/../../'; 
  $pagetitle = 'Feedback/helpdesk';

  include $path . 'includes/header-hi-new.html.php'; 
?>
<div class="container">
   <div id="content" class="content group">
    <div class="main">
      
      <?php include 'hrifeedback_helpdesk.html.php'; ?>	      
     		
    </div><!-- end .main -->
    
   </div><!-- end .content -->
  </div><!--End of .container -->
  
 <!-- <div class="container">-->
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
	    date_default_timezone_set('Asia/Kolkata');
            $lastmod = date("M d, Y @ h:ia", filemtime($file));
            // echo "Last updated: " . $lastmod;
            echo "Last updated: " . date('d-m-Y');
    	         ?>
        </div> <!--End of .cols3 -->  

   
	  <?php include $path . 'includes/footer-hi.html.php'; ?> 
 
<!--  </div>--><!--End of .container -->  
  <script src="/js/hri.jquery.js""></script>
   
 </body>
</html>


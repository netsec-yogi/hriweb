<?php 
  $path = getcwd() . '/../../../../../'; 
  $pagetitle = 'List of events(meetings, seminars, colloquia etc.) in Mathematics';

  include $path . 'includes/head-responsive.html.php'; 
?>
<div class="container">
   <div class="row row-padding content group">
    <div class="main">

      <h1 class="people">List of Events in Mathematics</h1>
 	    
      <?php include 'meetings.inc.php'; ?>	   
        		
    </div><!-- end .main -->
    
   </div><!-- end .content -->
  </div><!--End of .container -->

 <!-- <div class="container">-->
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
	    date_default_timezone_set('Asia/Kolkata');
            include $path . 'events/last_updated.inc.php';
            echo "Last updated: " . $lastmod;
    	         ?>
        </div> <!--End of .cols3 -->  

   
	  <?php include $path . 'includes/footer.html.php'; ?> 
   <!--</div>--><!--End of .container -->  
  <script src="/js/hri.jquery.js" type="text/javascript"></script>
</body>
</html>


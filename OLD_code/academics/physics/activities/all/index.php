<?php 
  $path = getcwd() .'/../../../../'; 
  $pagetitle = 'List of events(meetings, seminars, colloquia etc.) in Physics';

  include $path . 'includes/head-responsive.html.php'; 
?>
<div class="container">
   <div class="row row-padding content group">
    <div class="main">

      <h1 class="people">List of Events(meetings, seminars, colloquia etc.) in Mathematics</h1>
 	    
      <?php include 'past_meetings.html.php'; ?>	   
        		
    </div><!-- end .main -->
    
   </div><!-- end .content -->
  </div><!--End of .container -->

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
            $lastmod = date("M d, Y @ h:ia", filemtime($file));
            echo "Last updated: " . $lastmod;
    	         ?>
        </div> <!--End of .cols3 -->  

   
	  <?php include $path . 'includes/footer.html.php'; ?> 
  <script src="/js/keyboard-focus.jquery.js" type="text/javascript"></script>
</body>
</html>


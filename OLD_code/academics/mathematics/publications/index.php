<?php 
  $path = '/var/www/htdocs/'; 
  $pagetitle = 'List of Publications in Mathematics by HRI Members';

  include $path . 'includes/head-responsive.html.php'; 
?>
<div calss="container">
   <div id="content" class="row row-padding content group">
    <div class="main">

      <h1 class="people">List of Publications in Mathematics</h1>
 	    
      <?php include 'math_publications.inc.php'; ?>	   
        		
    </div><!-- end .main -->
    
   </div><!-- end .content -->
  </div><!--End of .container -->

  <!--<div class="container">-->
  <footer class="group">
      <div class="foot">
        <?php include 'includes/foot-nav.html.php'; ?>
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
         //   echo "Last updated: " . $lastmod;
             echo "Last updated: " . date('d-m-Y');
    	         ?>
        </div> <!--End of .cols3 -->  

   
	  <?php include 'includes/footer.html.php'; ?> 
  <!--</div>--><!--End of .container -->  
  <!--<script>
    var navigation = responsiveNav("#nav");
  </script>-->
</body>
</html>


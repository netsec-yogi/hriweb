<?php 
  $path = '/var/www/htdocs/'; 
  $pagetitle = 'List of Physics Colloquia at HRI';

  include $path . 'includes/head-responsive.html.php'; 
?>
   <div id="content" class="row row-padding content group">
    <div class="main">
     
     <?php include 'phy_colloquia.inc.php'; ?>     
     
    </div><!-- end .main -->
    
   </div><!-- end .content -->
  </div><!--End of .container -->

  <div class="container">
   <footer class="group">
      <div class="foot">
        <?php include $path . 'includes/foot-nav.html.php'; ?>
      <div class="feature">
        <div class="feature-col"> 
         <?php 
          //include.php
          $file = __FILE__;
	  date_default_timezone_set('Asia/Kolkata');
          $lastmod = date("M d, Y @ h:ia", filemtime($file));
          echo "Last updated: " . $lastmod;
         ?>
        </div>
   
        <?php include $path . 'includes/footer.html.php'; ?> 
  </div><!--End of .container -->  
  <!--<script>
    var navigation = responsiveNav("#nav");
  </script>--> 
   
 </body>
</html>


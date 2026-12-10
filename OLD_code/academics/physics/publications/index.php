<?php 
  $path = '/var/www/responsive/'; 
  $pagetitle = 'List of Publications in Physics by HRI Members';

  include $path . 'includes/head-responsive.html.php'; 
?>
   <div id="content" class="row row-padding content group">
    <div class="main">

      <h1 class="people">List of Publications in Physics</h1>
 	    
      <?php include 'phy_publications.inc.php'; ?>	   
        		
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
          $lastmod = date("M d, Y @ h:ia", filemtime($file));
 //         echo "Last updated: " . $lastmod;
            echo "Last updated: " . date('d-m-Y');
         ?>
        </div>
   
        <?php include $path . 'includes/footer.html.php'; ?> 
  </div><!--End of .container -->  
  <!--<script>
    var navigation = responsiveNav("#nav");
  </script>-->
</body>
</html>


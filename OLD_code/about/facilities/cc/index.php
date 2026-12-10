<?php 
   $path = getcwd() . '/../../../'; 

  $pagetitle = 'Computing Facilities at HRI';

   include $path . 'includes/head-responsive.html.php'; 
//   include $path . 'includes/header-new.html.php'; 
?>
 <div class="container">
   <div class="row row-padding content group">
    <div class="main">
      
      <?php include 'cc.html.php'; ?>	   
    </div><!-- end .main -->
    
   </div><!-- end .content -->
  </div><!--End of .container -->
  
  <!--<div class="container">-->
  	   <footer class="group">
      <div class="foot">
        <?php include $path. 'includes/foot-nav.html.php'; ?>
      </div> <!-- end .foot -->
      <div class="row row-padding foot-note">
            <div class="cols3">
             <?php
              //include.php
            $file = __FILE__;
	    date_default_timezone_set('Asia/Kolkata');
            $lastmod = date("M d, Y @ h:ia", filemtime($file));
 //           echo "Last updated: " . $lastmod;
             echo "Last updated: " . date('d-m-Y');
             ?>
        </div> <!--End of .cols3 -->


          <?php include $path . 'includes/footer.html.php'; ?>
  <!--</div>--><!--End of .container -->  
  
  <script>
    $(function() {
      $( document ).tooltip({
        track: true
      });
    });
  </script>
   
 </body>
</html>


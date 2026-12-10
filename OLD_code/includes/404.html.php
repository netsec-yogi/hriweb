<?php 

  header($_SERVER["SERVER_PROTOCOL"]." 404 Not Found"); 
  
  include_once '/usr/src/_includes/helpers.inc.php'; 
  $pagetitle = $section_title;
  include $path . 'includes/head-people.html.php';
  ?>
  <div class="container">
   <div id="content" class="row row-padding content group">
    
    <div class="main">
      <h1 class="error-box"><?php echo $section_title; ?></h1>
      <div class="button button-block small error-box">
     	 <p>
<!---         	The page you are looking for is NOT found in the server. Go back to <a href="/">Home</a> 
page. --->

        	There is no data / information currently for this page. Go back to <a href="/">Home</a> 
      	</p>
     </div>
     
     		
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
            $lastmod = date("M d, Y @ h:ia", filemtime($file));
            echo "Last updated: " . $lastmod;
           ?>
        </div> <!--End of .cols3 -->  

   
        <?php include $path . 'includes/footer.html.php'; ?> 
  
  <!-- <div class="container">
   <footer class="group">
      <div class="foot">
        <?php //include $path . 'includes/foot-nav.html.php'; ?>
      <div class="feature">
        <div class="feature-col"> 
         <?php 
          //include.php
          /*$file = __FILE__;
          $lastmod = date("M d, Y @ h:ia", filemtime($file));
//          echo "Last updated: " . $lastmod;*/
// changed on 22-1-2020
            echo "Last updated: " . date('d-m-Y');
         ?>
        </div>
   
        <?php //include $path . 'includes/footer.html.php'; ?> 
  </div> --><!--End of .container -->  
  <script src="/js/hri.jquery.js" type="text/javascript"></script>
 </body>
</html>

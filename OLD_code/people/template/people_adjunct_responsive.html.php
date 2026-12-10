<?php 
  $pagetitle = $section_title;
  include $path . 'includes/head-profile.html.php';
?>
  <div class="container">
   <div id="content" class="row row-padding content group">
    
    <div class="main">
      <h1 class="people"><?php echo $section_title; ?></h1>
      <?php $count = 0; ?>
      <div class="row row-padding group">
        <?php 
          foreach ($names as $name): 

            include $path .'people/adjunct_variables.inc.php';

            $count++;

           //display 2 results in a row
            if ($count % 2 == 0) { ?>
              <div class="people-list feature feature-col feature-col-last group">
            <?php } else { ?>  
              <div class="people-list feature feature-col group">
           
            <?php } ?>
        
          <div class="name-desig">
            <!-- display name -->
            <h3 class="member-name centered-text">
              <?php if ($url_adjunct_fac != '') { ?>
                <a target="_blank" title="External Link opens in a separate tab." href="<?php htmlout($url_adjunct_fac); ?>"> 
                    <?php htmlpurifyout($fullname); ?> 
                </a>
              <?php  
                } 
                else {
                  htmlpurifyout($fullname);
                }
              ?>
            </h3>
            <!-- designation, department & affiliation in the next line -->
            <!-- designation -->
            <p class="member-dept text centered-text"><?php htmlout($desig); ?>, 
              <!-- discipline -->
              <?php //htmlout($dept); ?><!--<br>-->
              <!-- affiliation -->
            <?php htmlpurifyout($affiliation); ?>, <?php htmlpurifyout($aff_place); ?></p> <!-- /.member_dept -->
          </div> <!-- /.name-desig -->
          <div class="col-narrow">
            <!-- profile picture -->
            <figure class="profile_pic">
              <?php
                // display image viz "$lname.jpg, if available"
                if (file_exists('/var/www/htdocs/people/images/' . $dept . '/' . $full_name . '.jpg')) {
              ?>
          
                <img src="/people/images/<?php echo $dept; ?>/<?php echo $full_name; ?>.jpg" alt="<?php echo $name; ?>" />
              <?php
                } else {
              ?>
                <!-- use the dummy image -->
                  <img src="/images/DummyImages/dummyImage.png" alt="pic not available" />
              <?php } ?> 
            </figure> <!-- /.profile_pic -->
          </div> <!-- /.col-narrow -->
          <div class="col-wide-right">
            <ul>
              <!-- display email -->
              <li>                          
              <?php if ($email != '' && $email != '-' && $email != '--') ?>
                <strong class="data_head">Email : </strong>
                <?php htmlout($email); ?>
              </li>

              <!-- display area of research -->
              <li>
                <?php if ($research_area != ''): ?>
                  <strong class="data_head">Area of Research: </strong>
                  <?php 
                    htmlpurifyout($research_area); 
                    endif;
                  ?>
              </li>

              <!-- display area of interest -->
              <li>
                <?php if ($interest_area != ''): ?>
                  <strong class="data_head">Area of Interest: </strong>
                  <?php 
                    htmlpurifyout($interest_area); 
                    endif;
                  ?>
              </li>

              <li>
                <!-- display the official url, if exists -->
                <?php  if ($url_adjunct_fac != ''): ?>
                
                <strong class="data_head">URL: </strong><a target="_blank" title="External Link opens in a separate tab." href="<?php htmlout($url_adjunct_fac); ?>">  
                  <?php htmlout($url_adjunct_fac); ?>
                  </a>
                  <?php endif; ?>
                
              </li>
            
            </ul>
          </div> <!-- /.col-wide-right -->
        </div> <!-- /.feature feature-column -->
	<?php if ($count % 2 == 0): ?>
            <div class="clearfix"></div><?php endif; ?>

        <?php endforeach; ?>
      </div> <!-- /.row row-padding activities group -->
     <!-- end .profile -->
     
     		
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
            include $path . 'people/adjunct_last_updated.inc.php';
           ?>
        </div> <!--End of .cols3 -->  

   
        <?php include $path . 'includes/footer.html.php'; ?> 
  
  <script src="/js/jquery-1.8.3.min.js" type="text/javascript"></script>
  <script src="/js/responsiveTabs.js"></script>
 <script src="/js/hri.jquery.js" type="text/javascript"></script>
 </body>
</html>

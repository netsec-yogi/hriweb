<?php 
  include $path . 'includes/head-profile.html.php';
?>
<div class="container">
   <div id ="content" class="row row-padding content group">
    
    <div class="main">
    
      <h1 class="people"><?php htmlout($name); ?></h1>
    
      <div class="image">
        <?php if (isset($email) and $email != '' and $email != '-' and $email != '--') { ?>
          <img src="/people/images/Administration/<?php htmlout($email); ?>.jpg" alt="<?php htmlout($name); ?>">  
        <?php } else { ?>
          <img src="/people/images/Administration/<?php htmlout($lname); ?>.jpg" alt="<?php htmlout($name); ?>">      
        <?php } ?>
      </div><!-- end .image -->
     <div class="profile">
       
      <!--<section>-->
         <ul>
           <li><strong>Designation: </strong><?php htmlout($desig); ?></li>
           <li><strong>Section: </strong><?php htmlout($dept); ?></li>

           <!-- subgroup -->
           <?php if (isset($subgp) and $subgp != ''): ?>
            <li><strong>Subgroup: </strong><?php htmlout($subgp); ?></li>
           <?php endif; ?>
	   
            <li>
              <strong>Email: </strong>
              <?php htmlout($row['email']); ?> [at]hri.res.in
              <?php  
                if (isset($email2) and $email2 != '') 
                {
                  echo ', ' . html($email2);
                }
              ?>
            </li> 
            
            <!-- room no -->
            <?php if (isset($room_no) and $room_no != ''): ?>
           <li><strong>Room: </strong><?php htmlout($room_no); ?></li>
           <?php endif; ?>

           <!-- phone (off) -->
           <li><strong>Phone Office: </strong>
            <?php 
              if ($phone_off2 != '' && $phone_off2 != '-' && 
      	          $phone_off2 != '--' && $phone_off2 != '0') 
              {
                echo '+91-532-227 ' . html($phone_off1) . ', ' . html($phone_off2); 
		
              } 
              elseif ($phone_off1 != '' && $phone_off1 != '-' && 
                      $phone_off1 != '--' && $phone_off1 != '0')
              {
                echo '+91-532-227 ' . html($phone_off1);
              } 
              else { ?>
                N/A
              <?php } ?>
           </li>

          <!-- phone (res) -->
          <li><strong>Phone Residence: </strong>
            <?php 
              if ($phone_res2 != '' && $phone_res2 != '-'  && 
                  $phone_res2 != '--' && $phone_res2 != '0') 
              {
                echo '+91-532-227 ' . html($phone_res1) . ', +91-532-' . html($phone_res2);
              } 
              elseif ($phone_res1 != '' && $phone_res1 != '-' && 
                      $phone_res1 != '--' && $phone_res1 != '0') 
              {
                echo '+91-532-227 ' . html($phone_res1);
              } 
              else { ?>
                N/A
              <?php } ?>
          </li>

          <!-- fax -->
          <?php if (isset($fax) and $fax != '' and $fax != '0'): ?>
          
            <li><strong>Fax: </strong><?php htmlout($fax); ?></li>

          <?php endif; ?>

          <!-- personal webpage -->
          <?php if ($personal_site == 'yes'): ?>

            <li><strong>Webpage: </strong>
              <a target="_blank" href="http://www.hri.res.in/~<?php htmlout($email); ?>/">
                http://www.hri.res.in/~<?php htmlout($email) ?>/
              </a>
            </li>
          <?php endif; ?>

          <!-- Area of research -->
          <?php if(isset($research_area) and $research_area != ''): ?>
          <li>
            <strong>Area of Work: </strong>
            <?php htmlout($research_area); ?>
          </li>

          <?php endif; ?>

          <!-- area of interest -->
          <?php if(isset($interest_area) and $interest_area != ''): ?>
          <li>
            <strong>Area of Interest: </strong>
            <?php htmlout($interest_area); ?>
          </li>

          <?php endif; ?>
             
          </ul></div><!-- end .profile -->
     		
    </div><!-- end .main -->
    
   </div><!-- end .content -->
  </div><!--End of .container -->
  

  <footer class="group">
      <div class="row row-padding foot-note">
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

  <script src="/js/responsive-nav.js" type="text/javascript"></script>
  <script src="/js/responsiveTabs.min.js"></script>
  <script src="/js/hri.jquery.js" type="text/javascript"></script>
  
 </body>
</html>

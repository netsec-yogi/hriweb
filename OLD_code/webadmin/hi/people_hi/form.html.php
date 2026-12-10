<?php 
  $pagetitle = 'Add Hindi Name';
  include $path . 'includes/head-admin-responsive.html.php'; 
?>
  <div class="container"> 
     <div id="content" class="row row-padding content group">
    
      <div class="main">
        <h1 class="people"><?php htmlout($pageTitle); ?></h1>
        <form action="?<?php htmlout($action); ?>" method="post">
          <!--First Name-->
          <div class="label">
            <label for="first_name">First Name: </label>
            <input type="text" name="first_name" id="first_name" value="<?php htmlout($first_name); ?>" readonly />
          </div>
          <!--end First Name-->

          <!--First Name in Hindi-->
          <div class="label">
            <label for="first_name_hi">First Name in Hindi: </label>
            <span lang="hi"><input type="text" name="first_name_hi" id="first_name_hi" value="<?php htmlout($first_name_hi); ?>" /></span>
          </div>
          <!--end First Name in Hindi-->

          <!--Middle Name-->
          <div class="label">
            <label for="middle_name">Middle Name: </label>
            <input type="text" name="middle_name" id="middle_name" value="<?php htmlout($middle_name); ?>" readonly />
          </div>
          <!--end Middle Name-->

          <!--Middle Name in Hindi-->
          <div class="label">
            <label for="middle_name_hi">Middle Name in Hindi: </label>
            <span lang="hi"><input type="text" name="middle_name_hi" id="middle_name_hi" value="<?php htmlout($middle_name_hi); ?>"></span>
          </div>
          <!--end Middle Name in Hindi-->

          <!--Last Name-->
          <div class="label">
            <label for="last_name">Last Name: </label>
            <input type="text" name="last_name" id="last_name" value="<?php htmlout($last_name); ?>" readonly />
          </div>
          <!--end Last Name-->
          
           <!--Last Name in Hindi-->
          <div class="label">
            <label for="last_name_hi">Last Name in Hindi*: </label>
            <span lang="hi"><input type="text" name="last_name_hi" id="last_name_hi" value="<?php htmlout($last_name_hi); ?>" required /></span>
          </div>
          <!--end Last Name in Hindi-->

          <div class="inline-submit">
            <input type="hidden" name="id" value="<?php htmlout($id); ?>">
            <input type="submit" class="inline-button" value="<?php htmlout($button); ?>">
          </div>

        </form>
	 <p><a href="/webadmin/">Return to CMS home</a></p>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->
  
    <?php include $path . 'includes/footer-cms2.html.php'; ?>
  </body>
</html>

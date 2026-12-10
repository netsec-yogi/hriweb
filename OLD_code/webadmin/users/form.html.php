<?php 
  $pagetitle = 'Add/Edit User Roles';
  include $path . 'includes/head-admin-responsive.html.php'; 
?>

    <div class="container">
      <div id="content" class="content">
    
        <div class="main">
	  <p><a href="/webadmin/">Return to CMS home</a></p>
          <h1 class="people"><?php htmlout($pageTitle); ?></h1>
          <form action="?<?php htmlout($action); ?>" method="post">
    
            <div class="label">
              <label for="email">Email: </label>
              <input type="text" name="email" id="email" value="<?php htmlout($email); ?>">
              <div id="search-result"></div>
            </div>
      
            <fieldset>
              <legend class="role">Add Roles:</legend>
              <?php for ($i = 0; $i < count($roles); $i++): ?>
                <div class="check-box">
                  <label for="role<?php echo $i; ?>" class="role-label label-block">
                    <input type="checkbox" class="checkbox-label" name="roles[]" id="role<?php echo $i; ?>"
                            value="<?php htmlout($roles[$i]['role_id']); ?>"
                    <?php
                      if ($roles[$i]['selected'])
                      {
                        echo ' checked';
                      }
                    ?> /><?php htmlout($roles[$i]['role_id']); ?>
                    <span class="text">: <?php htmlout($roles[$i]['description']); ?></span>
                  </label>
                </div>
              <?php endfor; ?>
            </fieldset>
            <div class="label">
              <input type="hidden" name="people_id" value="<?php htmlout($people_id); ?>">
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

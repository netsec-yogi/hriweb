<?php 
  $pagetitle = 'Edit/Translate Discipline Names in Hindi';
  include_once $path . 'includes/head-admin-responsive.html.php'; 
?>

    <div class="container">
       <div class="content">
      
        <div class="main">
          <h1><?php htmlout($pageTitle); ?></h1>
          <form action="?<?php htmlout($action); ?>" method="post">
            <fieldset>
              <!--discipline Name-->
              <div>
                <label for="discipline_name">Discipline Name: </label>
                <input type="text" name="discipline_name" id="discipline_name" value="<?php htmlout($discipline_name); ?>" readonly>
              </div>
              <!--end discipline Name-->
              <!--Discipline Name in hindi-->
              <div>
                <label for="discipline_name_hi">Discipline Name in Hindi*: </label>
                <input type="text" name="discipline_name_hi" id="discipline_name_hi" value="<?php htmlout($discipline_name_hi); ?>" required>
              </div>
              <!--end Discipline Name in hindi-->
            </fieldset>
            
            <div class="inline-submit">
              <input type="hidden" name="discipline_id" value="<?php htmlout($discipline_id); ?>">
              <input type="submit" class="inline-edit" value="<?php htmlout($button); ?>">
            </div><!--end div -->
          </form>
        </div><!-- end .main -->
      
      </div><!-- end .content -->
  </div><!--End of .container -->

      <?php include $path . 'includes/footer-cms2.html.php'; ?>
  </body>
</html>

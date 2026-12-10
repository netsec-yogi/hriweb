<?php 
  $pagetitle = 'Add/Edit Designation Name';
  include $path . 'includes/head-admin-responsive.html.php';
?>
    <div class="container">
      <div id ="content" class="row row-padding content group">
        <div class="main">

          <h1><?php htmlout($pageTitle); ?></h1>

          <?php if(isset($_SESSION['error'])): ?>
            <div class="error-box">
              <p><h2>Error: </h2><?php htmlout($_SESSION['error']); ?></p>
            </div> <!-- end .error-box -->
            <div class="space15"></div> <!-- /.space15 -->
          <?php endif; ?>

          <div class="success-box">
            <p><strong>Designation: </strong><?php htmlout(trim($_POST['designation_name'])); ?></p>
          </div>
          <!-- /.success-box -->
          <div class="space15"></div> <!-- /.space15 -->
          <div class="row row-padding activities">
            <form action="?<?php htmlout($action); ?>" method="post">
            <div class="cols3">
              <label for="designation_rank" class="label-block">Designation Rank: </label>
            </div> <!-- /.cols3 -->

            <div class="cols3">
                <input type="text" name="designation_rank" id="designation_rank" class="label-block" value="<?php htmlout(trim($_POST['designation_rank'])); ?>" />
            </div> <!-- /.cols3 -->

            <div class="cols3 cols3-last">
              <input type="hidden" name="designation_id" value="<?php htmlout(trim($_POST['designation_id'])); ?>">
              <input type="hidden" name="designation_name" value="<?php htmlout(trim($_POST['designation_name'])); ?>">
              <input type="submit" class="inline-button" name="action" value="Submit">
            </div> <!-- /.cols3 cols3-last -->
          </div> <!-- /.row row-padding activities -->
          
        </div><!-- end .main -->
      
      </div><!-- end .content -->
    </div><!--End of .container -->
  
  <?php include $path . 'includes/footer-cms2.html.php'; ?>
  
  </body>
</html>

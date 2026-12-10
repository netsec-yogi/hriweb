<?php 
  $pagetitle = 'Add member';
  include $path . 'includes/head-admin-responsive.html.php';
?>
    <div class="container">
      <div id="content" class="row row-padding content group">
       <!-- <pre><?php //print_r($GLOBALS); ?></pre>  -->
      <div class="main">
        <h1 class="people"><?php htmlout($pageStatus); ?></h1>
        <div class="purple">
          <h2><?php htmlout($name); ?></h2>
          <p>Duration: <?php htmlout($start_year); ?> to <?php htmlout($till_year); ?></p>
        </div>
        <!-- /.purple -->
        <form class="editform" action="?<?php htmlout($action); ?>" method="post">

          <!--Present Status-->
          <div class="label">
            <label for="mem_status">Status*: </label>
              <select name="mem_status" id="mem_status">
                <option value="">select</option>

                <?php foreach ($adjunct_state as $status): ?>

                <option value="<?php htmlout($status['mem_status_id']); ?>"
                <?php
                  if ($status['mem_status_id'] == $mem_status_id) 
                  {
                    echo 'selected';
                   } 
                ?>><?php htmlout($status['present_status']); ?></option>
 
                <?php endforeach; ?>
              </select>
            
          </div><!--end Present Status-->
         
          <div class="label">
            <!-- <div class="left"> --><input type="hidden" name="id" value="<?php
                htmlout($id); ?>">
            <input type="submit" class="inline-button" value="<?php htmlout($button); ?>"><!-- </div> -->

            <!--<div class="right">
              <a href="http://localhost:8888/HRI-official/test2/people/<?php //htmlout($discipline['discipline_name']); ?>/<?php //htmlout($email); ?>"><button><?php //htmlout($button2); ?></button></a>
              <input type="hidden" name="id" value="<?php htmlout($id); ?>">
            </div>-->
          </div><!--end div -->
        </form>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->
  
  <!-- <div class="foot">
    <footer>
      <div class="update"> 
      <?php //include '../../includes/inc/update.inc.php'; ?>
        </div> -->

      <?php include $path . 'includes/footer-cms2.html.php'; ?>
  </body>
</html>
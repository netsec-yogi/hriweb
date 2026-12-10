<?php 
  $pagetitle = 'Edit Designation Details';
  include '/usr/src/_includes/db.inc.php'; 
  include $path . 'includes/head-admin-responsive.html.php';
?>

    <div class="container">
      <div id="content" class="row row-padding content group">
    
      <div class="main">
        <h1 class="people">Edit Details: </h1>

        <div class="alizarin-box">
          <h2>Name : <?php htmlout($name); ?></h2>
          <p>Designation: <?php htmlout($designation); ?></p>
        </div><!--end Designation-->
        
        
        <form action="?<?php htmlout($action); ?>" method="post">
          
          <div class="space15"></div>
          <script type="text/javascript">
              $(document).ready(function(){
                $(".chosen-select").data("placeholder","Select ...").chosen();
              });
            </script>

          <div class="space15"></div>
            <!--Discipline-->
            <div>
              <label for="discipline">Discipline*: </label>
              <select name="discipline[]" id="discipline" class="form-elements chosen-select" multiple data-placeholder="Select ...">
                <?php foreach ($depts as $discipline): ?>
                <option value="<?php htmlout($discipline['discipline_id']); ?>"
                  <?php  
                    if ($discipline['selected']) 
                    {
                      echo 'selected';
                    }
                  ?>><?php htmlout($discipline['discipline_name']); ?></option>
                <?php endforeach; ?>
              </select>

            </div><!--end Discipline-->

          <div class="space15"></div>

          <div>
            <label for="subgp">Mathematics/Physics Subgroup</label>
            <select name="subgp[]" id="subgp" class="form-elements chosen-select" multiple data-placeholder="Select the sugroup...">
              <?php foreach ($subgps as $subgp): ?>
                <option value="<?php htmlout($subgp['subgp_id']) ?>"
                  <?php 
                    if ($subgp['selected']) 
                    {
                      echo 'selected';
                    }
                  ?>><?php htmlout($subgp['subgp_name']) ?></option>

              <?php endforeach; ?>
            </select>
          </div><!--end Subgroup-->

          <div class="space15"></div>

          <div class="label">
            <label for="start_date">Date From*: </label>
            <input type="date" name="start_date" id="start_date" value="<?php htmlout($start_date); ?>" required >
          </div><!--end starting date-->

          <div class="space15"></div>

          <!--ending date-->
          <div class="label">
            <label for="till_date">Date Till: </label>
            <input type="date" name="till_date" id="till_date" max="<?php date_default_timezone_set('Asia/Kolkata'); echo date('Y-m-d'); ?>" value="<?php htmlout($till_date); ?>">
          </div><!--end ending date-->

          <div class="space15"></div>

          <!--Present Status-->
          <div class="label">
            <label for="mem_status">Status (for this designation)*: </label>
              <select name="mem_status" id="mem_status">
                <option value="">select</option>

                <?php foreach ($state as $status): ?>

                <option value="<?php htmlout($status['mem_status_id']); ?>"
                <?php
                  if ($status['mem_status_id'] == $current_status) 
                  {
                    echo 'selected';
                   } 
                ?>><?php htmlout($status['present_status']); ?></option>
 
                <?php endforeach; ?>
              </select>
            
          </div><!--end Status-->
          
          <div class="space15"></div>
          
          <div class="label">
            <input type="hidden" name="id" value="<?php htmlout($id); ?>">
            <input type="hidden" name="designation" value="<?php htmlout($designation_id); ?>">
            <input type="submit" class="inline-button" name="action" value="<?php htmlout($button); ?>">
          </div><!--end div -->
        </form>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->

      <?php include $path . 'includes/footer-cms2.html.php'; ?>
  </body>
</html>

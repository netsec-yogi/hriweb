<?php 
  $pagetitle = 'Log In'; 
  include $path . 'includes/head-admin-responsive.html.php';
?>
  <div class="container">
    <div id="content"  class="content row row-padding group">
    
      <div class="main">
	 <p><a href="/webadmin/">Return to CMS home</a></p>
        <h1>Manage Events</h1>
        <p><a href="?add">Add new event</a></p>

        <div class="table-container-outer">
            <div class="table-container">
              <table class="list">
                <thead>  
                  <tr>
                    <th></th>
                    <th>Name of the Events/Meetings</th>
                    <th>Duration</th>
                    <th>Category</th>
                    <th>Optional Information</th>
                    <th colspan="2">Action </th>
                  </tr>
                </thead>

                <tbody>
                  <?php foreach ($meetings as $meeting): ?>
                  <tr><td></td>
                    <!-- event Name -->
                    <td><?php htmlout($meeting['meeting_name']); ?></td>
                
                    <!--duraiton -->
                    <td>
                      <?php
                        if(trim($meeting['start_date']) != '' && trim($meeting['end_date'] != '')) 
                        {
                          if (trim($meeting['cont_start_date']) != '' && trim($meeting['cont_end_date'])) 
                          {
                            htmlout($meeting['start_date']); 
                            echo ' to '; 
                            htmlout($meeting['end_date']); 
                            echo ' and ';
                            htmlout($meeting['cont_start_date']); 
                            echo ' to '; 
                            htmlout($meeting['cont_end_date']);
                          } 
                          else 
                          {
                            htmlout($meeting['start_date']); 
                            echo ' to ';
                            htmlout($meeting['end_date']); 
                          }
                        }
                        if (trim($meeting['approx_time'])) 
                        {
                          htmlout($meeting['approx_time']);
                        }
                      ?>  
                    </td>

                    <!-- category -->
                    <td>
                      <?php
                        echo html($meeting['national_international']) . ' ' .html($meeting['school_workshop_conf_meeting']); 
                      ?>  
                    </td>

                    <!--  optional info -->
                    <td><?php htmlpurifyout($meeting['description']); ?></td>

                    <!--action -->
                    <td>
                      <form action="" method="post">
                        <div class="inline-submit">
                          <input type="hidden" name="id" value="<?php echo $meeting['id']; ?>" />
                          <input type="submit" name="action" class="inline-edit" value="Edit" />
                        </div>
                      </form>
                  </td>
                  <td>
                    <form action="" method="post">
                      <div class="inline-submit">  
                        <input type="hidden" name="id" value="<?php echo $meeting['id']; ?>" />
                        <input type="submit" name="action" class="inline-edit" value="Delete" />
                      </div>
                    </form>
                  </td>
                </tr>

                  <?php endforeach; ?>
                </tbody>
              </table><!-- end table.list -->
            </div><!-- end .table-container-outer -->
            </div><!-- end .table-container -->
        
          <p><a href="../">Return to CMS home</a></p>
      </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->

  <?php include $path . 'includes/footer-cms2.html.php'; ?>
  
  <!-- <div class="foot">
        <footer class="group">
            <div class="update">
              <?php //include.php
               /* $file = __FILE__;
                $lastmod = date("M d, Y @ h:ia", filemtime($file));
                echo "Last updated: " . $lastmod;*/
              ?>
            </div>
        <?php //include $path . 'includes/footer.html.php'; ?>
      </div> --><!--End of .foot -->
  </body>
</html>

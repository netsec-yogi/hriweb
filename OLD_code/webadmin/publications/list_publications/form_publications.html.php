<?php 
  $pagetitle = 'Add/Edit Publication';
  include $path . 'includes/head-admin-responsive.html.php'; 
?>
    <div class="container">
     <div class="content">
      <div class="main">
	<p><a href="/webadmin/">Return to CMS home</a></p>
        <h1 class="people"><?php htmlout($pageTitle); ?></h1>

        <p><?php //echo $msg; ?></p>
        <div class="row row-padding group">

          <form class="editform" action="<?php //htmlout($action); ?>" method="post">
            <fieldset>
                <!-- Title of Publication -->
                <div>
                  <label for="pub_title">Title of the publication: </label>
                  <input type="text" name="pub_title" value="<?php htmlout($pub_title); ?>" required />
                </div>
    
                <!-- Year of Publication -->
                <div class="label">
                  <label for="pub_year">Year of Publication (YYYY): </label>
                  <!-- <select name="pub_year" id="pub_year">
                    <?php  
                      /*$current_year = date("Y");
                      for ($year = 1960; $year <= $current_year; $year++) 
                      {*/
                        
                    ?> 
                    <option value=<?php //echo $year; ?> 
                      <?php  
                        //if ($pub_year == $year) { echo 'selected'; }
                      ?>
                      ><?php //echo $year; ?></option> 
                    <?php
                        
                      //}
                    ?>
                  </select> -->
                  <!-- <input type="text" id="pub_year" name="pub_year" size="4" value="<?php htmlout($pub_year); ?>" />  -->
                  <input type="number" id="pub_year" name="pub_year" size="4" min="1970" max="
                          <?php 
                            date_default_timezone_set('Asia/Kolkata');
                            echo date("Y"); ?>" value="<?php htmlout($pub_year); ?>"  />
                </div>
    
                <!-- Preprint/To appear/Published -->
                <div class="label">
                  <label for="preprint_pub">Preprint or Published?</label>
                  <select name="preprint_pub" id="preprint_pub" class="label class="label"">
                    <!-- <option value="">Select</option> -->
                    <option value="preprint" 
                      <?php if ($preprint_pub == 'preprint') { echo 'selected'; } ?>
                    >Preprint</option>
                    <option value="to appear"
                      <?php if ($preprint_pub == 'to appear') { echo 'selected'; } ?>
                    >To appear</option>
                    <option value="published"
                      <?php if ($preprint_pub == 'published') { echo 'selected'; } ?>
                    >Published</option>
                  </select>
                </div>
    
                <!-- Journonal/Conf. Proceedings/Books -->
                <div class="label">
                  <label>Category</label>
                  <select name="journal_book_conf_proc" id="journal_book_conf_proc" class="label class="label"">
                    <option value="journal"
                      <?php if ($journal_book_conf_proc == 'journnal') { echo 'selected'; } ?>
                    >Journnal</option>
                    <option value="conference proceedings"
                      <?php if ($journal_book_conf_proc == 'conference proceedings') { echo 'selected'; } ?>
                    >Conference Proceedings</option>
                    <option value="books"
                      <?php if ($journal_book_conf_proc == 'books') { echo 'selected'; } ?>
                    >Books</option>
                  </select>
                </div>
    
                <!-- arXiv id --> 
                <div class="label class="label"">
                  <label for="arxiv_id">arXiv id: </label>
                  <input type="text" id="arxiv_id" name="arxiv_id" value="<?php htmlout($arxiv_id); ?>" />
                </div>
                
                <!-- arXiv Link -->
                <div class="label class="label"">
                  <label for="arxiv_url">arXiv URL (if any): </label>
                  <input type="text" name="arxiv_url" id="arxiv_url" 
                    value="<?php htmlout($arxiv_url); ?>" />
                </div>
                
                <!-- Name of Journal -->
                <div class="label class="label"">
                  <label for="journal_name">Name of the Journal: </label>
                  <input type="text" name="journal_name" id="journal_name" 
                    value="<?php htmlout($journal_name); ?>" />
                </div>

                <!-- Year of Publication -->
                <div class="label">
                  <label for="pub_year">Year of Publication (YYYY): </label>
                  
                  <!-- <input type="text" id="pub_year" name="pub_year" size="4" value="<?php htmlout($pub_year); ?>" />  -->
                  <input type="number" id="pub_year" name="pub_year" size="4" min="1970" max="
                          <?php 
                            date_default_timezone_set('Asia/Kolkata');
                            echo date("Y"); ?>" value="<?php htmlout($pub_year); ?>" required />
                </div>
                
                <!-- Link -->
                <div class="label">
                  <label for="link_url">Link URL: </label>
                  <input type="text" name="link_url" id="link_url" 
                    value="<?php htmlout($link_url); ?>" />
                </div>
    
                <div class="label">
                  <!-- <div class="left"> -->
                  <input type="hidden" name="publication_id" value="<?php htmlout($publication_id); ?>">
                  <input type="hidden" name="id" value="<?php 
                        if ($id != '') { htmlout($id); } 
                        else 
                        {
                          $id = $_POST['id'];
                          htmlout($id);
                        }
                      ?>" />
                  <input type="submit" name="action" value="<?php htmlout($button); ?>" class="submit-button" /></div>
    
                </div><!--end div -->
              </fieldset>
            </form>
          </div> <!-- end .row.row-padding.group -->
	 <p><a href="/webadmin/">Return to CMS home</a></p>
        </div><!-- end .main -->
    
    </div><!-- end .content -->
  </div><!--End of .container -->
  
  <?php include $path . 'includes/footer-cms2.html.php'; ?>

  </body>
</html>

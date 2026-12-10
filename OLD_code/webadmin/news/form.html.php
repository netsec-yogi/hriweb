<?php 
  $pagetitle = 'Add/Edit News'; 
  include_once $path . 'includes/head-admin-responsive.html.php'; ?>
  
    <div class="container">
      <div id="content" class="row row-padding content group">
        <div class="main">
	<p><a href="/webadmin/">Return to CMS home</a></p>
          <h1><?php htmlout($pageTitle); ?></h1>
          <form action="?<?php htmlout($action); ?>" method="post">
            <!-- News Headlines -->
            <div class="label">
              <label for="news_title">News Headline*: </label>
              <input type="text" name="news_title"
                id="news_title" value="<?php htmlout($news_title); ?>" required />
            </div><!--end News Headlines -->

            <!-- News in Detail -->
            <div class="label">
              <label for="news_content">News in Detail:</label>
              <textarea id="news_content" name="news_content" rows="10" cols="71"><?php
                    htmlout($news_content); ?></textarea>
            </div><!--end News in Detail -->

            <!-- News in Detail -->
            <div class="label">
              <label for="news_content2">Optional Details (to appear after 'Click here'): </label>
              <textarea id="news_content2" name="news_content2" rows="10" cols="71">
                  <?php htmlout($news_content2); ?></textarea>
            </div><!--end News in Detail -->
            <p><strong>Default will be 'Click here'.</strong></p>

            <!-- News link (url) -->
            <div class="label">
              <label for="url">News Link (url): </label>
              <input type="url" name="url"
                id="url" value="<?php htmlout($url); ?>">
            </div><!--end News Link (url-->

            <!-- News Date -->
            <div class="label">
              <label for="news_date">News Date:  </label>
              <input type="date" 
                name="news_date" id="news_date" value="<?php htmlout($news_date); ?>">
             
            </div><!--end News Date-->
            
            <!-- news/award -->
            <div class="label">
              <label for="news_awards">News Category</label>
              <select name="awards_other" id="news_awards">
                <?php foreach ($setlist as $key => $value): ?>
                <option value="<?php htmlout($value); ?>" 
                  <?php  
                    if($awards_other == $value) 
                    {
                      echo 'selected';
                    }
                  ?>><?php htmlout($value); ?></option> 
                 
                <?php endforeach; ?>
              </select>
            </div>

            <!-- Current or Archive -->
            <div class="label">
             <label for="current_archive">Is this current news?*: </label>
                <input type="checkbox" name="current_archive" value="current" 
                  <?php if ($current_archive): ?> 
                  checked ="checked" <?php endif; ?> />Yes
                <!--<input type="checkbox" name="current_archive" value="archive" 
                  <?php //if (!$current_archive): ?> 
                  checked ="checked" <?php //endif; ?> />Archive-->
              
            </div><!--end current/archive-->
            <div class="inline-submit">
              <input type="hidden" name="news_id" value="<?php
                  htmlout($news_id); ?>">
              <input type="submit" class="inline-button" value="<?php htmlout($button); ?>">
            </div>
          </form>
	<p><a href="/webadmin/">Return to CMS home</a></p>
        </div><!--End of .main -->
      </div><!--End of .content, .group -->
      
    </div><!--End of .container -->
    
      <?php include $path . 'includes/footer-cms2.html.php'; ?>
    
  </body>
  </html>

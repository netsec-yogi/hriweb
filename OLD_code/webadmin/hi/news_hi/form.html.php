<?php 
  $pagetitle = 'Translate/Edit News';
  include $path . 'includes/head-admin-responsive.html.php'; 
?>
    <div class="container">   
      <div class="container">    
        <div id="content" class="row row-padding content group">
          <div class="main">
	    <p><a href="../">Return to CMS home</a></p>
            <h1><?php htmlout($pageTitle); ?></h1>
            <form action="?<?php htmlout($action); ?>" method="post">
              <!-- News Headlines -->
              <div class="label">
                <label for="news_title">News Headline: </label>
                <input type="text" name="news_title" id="news_title" value="<?php htmlout($news_title); ?>" readonly />
              </div><!--end News Headlines -->
              
              <!-- News Headlines in Hindi -->
              <div class="label">
                <label for="news_title_hi">News Headline in Hindi: </label>
                <input type="text" name="news_title_hi" id="news_title_hi" value="<?php htmlout($news_title_hi); ?>">
              </div><!--end News Headline in Hindis -->

              <!-- News in Detail -->
              <div class="label">
                <label for="news_content"">News in Detail:</label>
              
                  <textarea id="news_content"  name="news_content" rows="10" cols="71" readonly><?php
                      htmlout($news_content); ?></textarea>
                </div>
              <!--end News in Detail -->

              <!-- News in Detail (Hindi) -->
              <div class="label">
                <label for="news_content_hi"">News in Detail (Hindi):</label>
                  <textarea id="news_content_hi" name="news_content_hi"" rows="10" cols="71">
                    <?php htmlout($news_content_hi); ?></textarea>
                </div>
              <!--end News in Detail (Hindi) -->

              <!-- News in Detail -->
              <div class="label">
                <label for="news_content2">Optional Details (to appear after 'Click here'):
                </label>
                  <textarea id="news_content2"  name="news_content2" rows="10" cols="71" readonly>
                    <?php htmlout($news_content2); ?></textarea>
                
                <p>Default will be 'Click here'.</p>
              </div><!--end News in Detail -->

              <!-- News in Detail in Hindi -->
              <div class="label">
                <label for="news_content2_hi">Optional Details (to appear before 'यहाँ क्लिक करें।'):
                </label>
                  <textarea id="news_content2_hi" name="news_content2_hi" rows="10" cols="71" >
                    <?php htmlout($news_content2_hi); ?>
                  </textarea>
                
                <p>Default will be 'यहाँ क्लिक करें।'</p>
              </div><!--end News in Detail in Hindi -->

              <!-- News link (url) -->
              <div class="label">
                <label for="url">News Link (url): </label>
                <input type="url" name="url" id="url" value="<?php htmlout($url); ?>" readonly>
              </div><!--end News Link (url-->

              <!-- News link in Hindi (if any) (url_hi) -->
              <div class="label">
                <label for="url_hi">News Link in Hindi (if any) (url_hi): </label>
                <input type="url_hi" name="url_hi" id="url_hi" value="<?php htmlout($url_hi); ?>">
              </div><!--end News Link in Hindi (if any) (url_hi)-->

              <!-- News Date -->
              <div class="label">
                <label for="news_date">News Date: </label>
                <input type="date" name="news_date" id="news_date" value="<?php htmlout($news_date); ?>" readonly>
                
              </div><!--end News Date-->

              <div class="inline-submit">
                <input type="hidden" name="news_id" value="<?php htmlout($news_id); ?>">
                <input type="submit" class="inline-button" value="<?php htmlout($button); ?>">
              </div>
            </form>
		 <p><a href="../">Return to CMS home</a></p>
          </div><!--End of .main -->
        </div><!--End of .content, .group -->
      
    </div><!--End of .container -->
    <?php include $path . 'includes/footer-cms2.html.php'; ?>
   
  </body>
  </html>

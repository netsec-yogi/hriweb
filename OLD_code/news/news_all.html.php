        <ul class="event-list">
          <?php 

            foreach ($news as $news_item): 
            { 
              //display the news title in bold face 
              echo '<li><h3 class="news-headline news">'; 
              htmlout($news_item['news_title']); 
              echo ': </h3>'; 
	
	     //display news content
	     if (!empty($news_item['news_content']))
	     {
	        echo '<p>' . $news_item['news_content'] . '</p>';            
       	     }
              //display url 
              if (!empty($news_item['news_content2']) && !empty($news_item['url'])) 
              {
                echo '<p><a target="_blank" href="' . $news_item['url'] . '">Click here</a> ';
                htmlout($news_item['news_content2']); 
              	echo '</p>';
	      } 
              elseif(!empty($news_item['url'])) 
              {
                echo '<a target="_blank" href="' . $news_item['url'] . '">Click here</a> ';
              }
             /* else
              {
                htmlout($news_item['news_content']);
              }*/
               
              echo '</li>'; 
            } 
            endforeach;
          ?>  

        </ul>
  


<style>
/* The "NEW" Badge Style */
.badge-new {
    background-color: #ef4444; /* Vibrant modern red */
    color: #ffffff;            /* White text */
    font-family: system-ui, -apple-system, sans-serif;
    font-size: 11px;           /* Clean, small text */
    font-weight: 700;          /* Bold */
    text-transform: uppercase; /* FORCED UPPERCASE */
    letter-spacing: 0.5px;     /* Slight spacing between letters */
    padding: 3px 8px;          /* Vertical and horizontal padding */
    border-radius: 4px;        /* Rounded corners */
    display: inline-block;     /* Keeps padding intact */
    vertical-align: middle;    /* Aligns perfectly next to text/titles */
    line-height: 1;            /* Prevents height distortion */
}

</style>



<div class="row">
  <div class="feature-col news">
   
    <h2>News</h2>
        <ul>
          <?php 
/*
            foreach ($news as $news_item): 
            { 
	      
              //display the news title in bold face 
              echo '<li><strong>'; 
              htmlout($news_item['news_title']);
//	      if (str_contains($news_item['news_title'], "6-DEC-2026:")) {
  // 			echo '<a href="https://www.hri.res.in/~physics/STSE_Poster.pdf">Flyer</a>';
//		} 
              //echo ': </strong>'; 

//for adding new badge 


// 2. Create DateTime objects for both the news date and the current time
$news_date = new DateTime($news_date_string);
$current_date = new DateTime(); // Defaults to right now

// 3. Calculate the absolute difference between the two dates
$interval = $current_date->diff($news_date);

// 4. Get the total number of days from the interval
$days_passed = $interval->days;

// 5. Check if it's less than 15 days
      

              $news_date_string = $news_item['news_date']; 


              //display contents which are all non-empty 
	      if (!empty($news_item['content2_external']) && !empty($news_item['content2_external'])) 
              {
                echo '<strong>:</strong><a target="_blank" href="' . $news_item['url'] . '"> Click here</a> '; 
                htmlout($news_item['content2_external']);
              } 
              elseif (!empty($news_item['url'])) 
              {
                echo '<strong>:</strong><a target="_blank" href="' . $news_item['url'] . '"> Click here</a> ';
              }
	      if ($days_passed < 15) {
    		echo '<span class="badge-new">NEW!</span>'; //adding the new badge using the logic above
	      }

              echo '</li>';     
        } 
            endforeach;

*/

//This is a snippet for TSE2026. Remove after the event.



foreach ($news as $news_item): 
    echo '<li><strong>'; 
    
    // Check if the title contains "6-Dec-2026" (case-insensitive check is safer)
 //   if (stripos($news_item['news_title'], '6-Dec-2026') !== false) {
//	$temp_variable='Click to see the Poster' ;
	//echo '<li><strong>';
  //      htmlout($news_item['news_title']);
//	echo '</strong> ;
//	echo '<a href="https://www.hri.res.in/~physics/STSE_Poster.pdf" target="_blank">';
//        htmlout($temp_variable);
//	echo '</a>';	
//	htmlout(' Registration Link');
        
   // } else {
        htmlout($news_item['news_title']);
   // }

    // Assign and calculate date difference for the "NEW!" badge
    $news_date_string = $news_item['news_date'];
    $news_date = new DateTime($news_date_string);
    $current_date = new DateTime(); 
    $interval = $current_date->diff($news_date);
    $days_passed = $interval->days;

    // Display external links / content if present
    if (!empty($news_item['content2_external']) && !empty($news_item['url'])) {
        echo '<strong>:</strong><a target="_blank" href="' . $news_item['url'] . '"> Click here</a> '; 
        htmlout($news_item['content2_external']);
    } elseif (!empty($news_item['url'])) {
        echo '<strong>:</strong><a target="_blank" href="' . $news_item['url'] . '"> Click here</a> ';
    }

    // Add the "NEW!" badge if less than 15 days old
    if ($days_passed < 15) {
        echo ' <span class="badge-new">NEW!</span>'; 
    }

    echo '</li>';     
endforeach;
          ?>

  
        </ul>


      <!--</div>--><!-- end .scrollingtext -->
    <!--</div>--><!-- end .horizontal-scroller -->
<!-- Commented More news line on 27-8-2020 Sanjai --->
 <!--     <p class="more"><a href="/news/">More News &gt;&gt;</a></p>
 --->

  </div><!-- end .news -->



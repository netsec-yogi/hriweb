<div class="topnav">
  <nav>
    <ul>

<!---      <li><a target="_blank" href="http://www.hri.res.in/~tenders/etenders/e-tenders.html" title="Link will open in a new tab.">e-Tenders</a></li> --->

      <li><a href="/tenders/">Tenders</a></li>

       <!--- <li><a target="_blank" href="http://www.hri.res.in/~rtihri/" title="Link will open in a new tab.">RTI </a></li> --->

<!---      <li><a target="_blank" href="http://www.hri.res.in/~rtihri/HRI-RTI-Disclosures.pdf" title="Link will open in a new tab.">RTI Disclosures </a></li> ---> 

       <li><a target="_blank" href="http://www.hri.res.in/rtihri/" title="Link will open in a new tab.">RTI </a></li>

      <li><a target="_blank" href="http://www.hri.res.in/~vigilanceinfo/vigilance-info.html" title="Link will open in a new tab.">Vigilance</a></li>
      <li><a href="/about/facilities/library/">Library</a></li>

<!---       <li><a href="/about/facilities/cc/">Computing Facilities</a></li> --->

<!---       <li><a target="_blank" href="http://www.hri.res.in/~advertiseinfo/computing/computing.html" title="Link will open in a new tab."> Computing </a></li> --->

       <!--- <li><a href="http://www.hri.res.in/~advertiseinfo/computing/computing.html"> Computing </a></li> ---> 
       <li><a href="http://www.hri.res.in/about/facilities/cc/"> Computing </a></li>

      <!--<li><a target="_blank" href="http://www.hri.res.in/~libweb/" title="Link will open in a new tab.">Library</a></li>-->
      <!--- <li><a href="/about/facilities//cluster/">Cluster Computing</a></li> --->
      <li><a target="_blank" href="http://www.hri.res.in/recap/" title="Link will open in a new tab.">RECAPP</a></li>
      <li><a href="/tele-directory/">Telephone Directory</a></li>      
      <li><a href="/webmail/"><span>Webmail</span></a></li>

<li><a href="
              
		 <?php
                  include $path . 'includes/get_current_url.inc.php';
                  // to trim the last portion of the url if its repeated twice
                  $dir_names = preg_split("/\//", $url);

                  $files = array_slice($dir_names, -2);

                  if ($files[0] === $files[1])
                  {
                    $url_trim = str_replace("{$files[0]}/{$files[1]}", $files[0], $url);
                    $url = $url_trim;

                    echo $url . '/hi/';

                  }
                  else
                  {
                    $url = getCurrentUrl();
                    echo $url . '/hi/';
                  }
                ?>
                ">हिन्दी संस्करण</a></li>

<!---      <li><a target="_blank" href="http://www.hri.res.in/~advertiseinfo/major-achievements/achievements.html" title="Link will open in a new tab.">Major Achievements</a></li> --->

<!---      <li><a target="_blank" href="http://www.hri.res.in/~advertiseinfo/admin/HBNI-BILL-combined-with-short-notice.pdf" title="Link will open in a new tab.">HBNI Bill for Public Opinion </a></li> --->
    </ul>
  </nav>     
</div><!-- end .topnav -->

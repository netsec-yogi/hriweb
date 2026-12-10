<?php 
  date_default_timezone_set('Asia/Kolkata');
  // Use date function outside max function
  $lastmod_c		= date("M d, Y @ h:ia", max(filemtime($path . 'people/' . $dept . '/index.php'), filemtime($path . 'people/' . $dept . '/core/init.inc.php')));
  $lastmod_m    = date("M d, Y @ h:ia", filemtime($path . 'people/' . $dept . '/core/pages/adjunct-fac.inc.php'));
  $lastmod_v 		= date("M d, Y @ h:ia", filemtime($path . 'people/template/people_adjunct_responsive.html.php'));
  $lastmod_file = max($lastmod_c, $lastmod_m, $lastmod_v);
  $lastmod      = html(max($status_updated, $people_updated, $lastmod_c, $lastmod_m, $lastmod_v));
//  echo "Last updated: " . $lastmod;
echo "Last updated: " . date('d-m-Y');

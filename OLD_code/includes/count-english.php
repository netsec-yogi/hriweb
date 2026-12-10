<?php

        if (file_exists('count_english')) 
        {
                $fil = fopen('count_english', 'r');
                $dat = fread($fil, filesize('count_english')); 
                echo $dat+1;
                fclose($fil);
                $fil = fopen('count_english', 'w');
                fwrite($fil, $dat+1);
        }


//        else
//        {
//                $fil = fopen('count_english', w);
//                fwrite($fil, 1);
//                echo '1';
//                fclose($fil);
//        }
?>

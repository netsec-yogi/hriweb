<?php

        if (file_exists('count_hindi')) 
        {
                $fil = fopen('count_hindi', 'r');
                $dat = fread($fil, filesize('count_hindi')); 
                echo $dat+1;
                fclose($fil);
                $fil = fopen('count_hindi', 'w');
                fwrite($fil, $dat+1);
        }

//        else
//        {
//                $fil = fopen('count_hindi', w);
//                fwrite($fil, 1);
//                echo '1';
//                fclose($fil);
//        }
?>

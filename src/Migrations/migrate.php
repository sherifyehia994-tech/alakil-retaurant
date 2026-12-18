<?php
// require_once __DIR__ . '/./connection/database.php';
// $dir = __DIR__ . '/migrations';
// $files=glob($dir . "/*.php");
// sort($files);
// foreach($files as $file){
//     require $file;
// }



require_once __DIR__ . '/connection/database.php';

$dir = __DIR__ . '/migrations';

$folders = scandir($dir);

foreach ($folders as $folder) {

    if ($folder === '.' || $folder === '..') {
        continue;
    }

    $folderPath = $dir . '/' . $folder;

    if (is_dir($folderPath)) {

        $files = glob($folderPath . '/*.php');

        sort($files);

        foreach ($files as $file) {
            require_once $file;
        }
    }
}
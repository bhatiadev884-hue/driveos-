<?php
$dir = new RecursiveDirectoryIterator(__DIR__);
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/^.+\.(php|js|sql)$/i', RecursiveRegexIterator::GET_MATCH);

foreach($files as $file) {
    if (strpos($file[0], 'replace_all.php') !== false) continue;
    $content = file_get_contents($file[0]);
    $new_content = str_replace('rent_per_day', 'rent_per_hour', $content);
    $new_content = str_replace('Rent Per Day', 'Rent Per Hour', $new_content);
    $new_content = str_replace('/day', '/hr', $new_content);
    $new_content = str_replace('/ day', '/ hr', $new_content);
    $new_content = str_replace('per day', 'per hour', $new_content);
    if ($content !== $new_content) {
        file_put_contents($file[0], $new_content);
        echo "Updated: {$file[0]}\n";
    }
}
echo "Replacement complete.";
?>

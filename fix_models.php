<?php
$dir = new RecursiveDirectoryIterator(__DIR__);
$ite = new RecursiveIteratorIterator($dir);
$files = new RegexIterator($ite, '/^.+\.(php|js|sql)$/i', RecursiveRegexIterator::GET_MATCH);

foreach($files as $file) {
    if (strpos($file[0], 'fix_models.php') !== false) continue;
    if (strpos($file[0], 'agency\\add_car.php') !== false || strpos($file[0], 'agency/add_car.php') !== false) continue;
    if (strpos($file[0], 'agency\\edit_car.php') !== false || strpos($file[0], 'agency/edit_car.php') !== false) continue;

    $content = file_get_contents($file[0]);
    $new_content = $content;

    // Display updates
    $new_content = str_replace(
        "<?= htmlspecialchars(\$car['model']) ?>",
        "<?= htmlspecialchars(\$car['company'] . ' ' . \$car['car_name'] . ' ' . \$car['model']) ?>",
        $new_content
    );
    $new_content = str_replace(
        "<?= htmlspecialchars(\$b['model']) ?>",
        "<?= htmlspecialchars(\$b['company'] . ' ' . \$b['car_name'] . ' ' . \$b['model']) ?>",
        $new_content
    );
    $new_content = str_replace(
        "<?= htmlspecialchars(\$trip['model']) ?>",
        "<?= htmlspecialchars(\$trip['company'] . ' ' . \$trip['car_name'] . ' ' . \$trip['model']) ?>",
        $new_content
    );

    // SQL query updates
    $new_content = str_replace(
        "SELECT b.*, c.model,",
        "SELECT b.*, c.company, c.car_name, c.model,",
        $new_content
    );
    
    // Search condition updates in available_cars.php
    $new_content = str_replace(
        "c.model LIKE ?",
        "(c.company LIKE ? OR c.car_name LIKE ? OR c.model LIKE ?)",
        $new_content
    );
    
    // Search condition params
    $new_content = str_replace(
        "\$params[] = \"%{\$search}%\";", 
        "\$params[] = \"%{\$search}%\";\n    \$params[] = \"%{\$search}%\";\n    \$params[] = \"%{\$search}%\";",
        $new_content
    );
    
    // database.sql update
    $new_content = str_replace(
        "`model` varchar(200) NOT NULL,",
        "`company` varchar(100) NOT NULL,\n  `car_name` varchar(100) NOT NULL,\n  `model` varchar(200) NOT NULL,",
        $new_content
    );

    if ($content !== $new_content) {
        file_put_contents($file[0], $new_content);
        echo "Updated: {$file[0]}\n";
    }
}
echo "Replacement logic complete.";
?>

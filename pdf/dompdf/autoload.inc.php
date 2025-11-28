<?php
/**
 * Dompdf Autoloader for non-Composer installations
 * This file provides PSR-4 autoloading for Dompdf and its dependencies
 */

// Define base paths
define('DOMPDF_DIR', __DIR__);
define('HTML5PHP_DIR', dirname(__DIR__) . '/html5-php-2.8.1');

spl_autoload_register(function ($class) {
    // Map namespaces to directories
    $prefixes = [
        'Dompdf\\' => DOMPDF_DIR . '/src/',
        'Masterminds\\' => HTML5PHP_DIR . '/src/'
    ];

    foreach ($prefixes as $prefix => $base_dir) {
        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            continue;
        }

        // Get the relative class name
        $relative_class = substr($class, $len);

        // Replace the namespace prefix with the base directory, replace namespace
        // separators with directory separators in the relative class name, append
        // with .php
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

        // If the file exists, require it
        if (file_exists($file)) {
            require $file;
            return true;
        }
    }
    return false;
});

// Load the main Cpdf library (non-namespaced)
if (file_exists(DOMPDF_DIR . '/lib/Cpdf.php')) {
    require_once DOMPDF_DIR . '/lib/Cpdf.php';
}

// Load helper functions
if (file_exists(DOMPDF_DIR . '/src/Helpers.php')) {
    require_once DOMPDF_DIR . '/src/Helpers.php';
}
?>

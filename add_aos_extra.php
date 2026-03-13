<?php
$dir = __DIR__ . '/resources/views';

$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
$files = new RegexIterator($iterator, '/\.blade\.php$/');

$replacements = [
    // Locations Pages
    '/<div\s+class="intro-content">/' => '<div class="intro-content" data-aos="fade-right">',
    '/<div\s+class="fact-card">/' => '<div class="fact-card" data-aos="zoom-in">',
    '/<div\s+class="detail-image">/' => '<div class="detail-image" data-aos="fade-right">',
    '/<div\s+class="detail-text-box">/' => '<div class="detail-text-box" data-aos="fade-left">',
    '/<div\s+class="detail-row reverse-layout">/' => '<div class="detail-row reverse-layout" data-aos="fade-up">', // If whole row
    '/<div\s+class="detail-row">/' => '<div class="detail-row" data-aos="fade-up">',
    
    // Actually applying aos to image/text box directly might conflict if I apply it to the whole row. Let's apply it just to the child items.
    // However doing both row and children is fine. Let's just do image and text-box directly.
    
    // Contact Us Page
    '/<div\s+class="contact-header">/' => '<div class="contact-header" data-aos="fade-down">',
    '/<form\s+class="contact-form"/' => '<form class="contact-form" data-aos="fade-right"',
    '/<div\s+class="contact-info-card">/' => '<div class="contact-info-card" data-aos="fade-left">',
    '/<div\s+class="info-item">/' => '<div class="info-item" data-aos="fade-up" data-aos-delay="100">',
];

foreach ($files as $file) {
    if (!$file->isFile()) continue;
    
    $path = $file->getPathname();
    
    // Ignore layouts
    if (strpos($path, 'layouts') !== false) {
        continue; 
    }

    $content = file_get_contents($path);
    $original = $content;

    foreach ($replacements as $pattern => $replacement) {
        $content = preg_replace($pattern, $replacement, $content);
    }
    
    if ($content !== $original) {
        file_put_contents($path, $content);
        echo "Updated: " . basename($path) . "\n";
    }
}
echo "Done.\n";

<?php
$dir = __DIR__ . '/resources/views';

$iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir));
$files = new RegexIterator($iterator, '/\.blade\.php$/');

$replacements = [
    // index.blade.php / General layout classes
    '/<div\s+class="city-card">/' => '<div class="city-card" data-aos="fade-up">',
    '/<div\s+class="service-card">/' => '<div class="service-card" data-aos="fade-up">',
    '/<div\s+class="service-box">/' => '<div class="service-box" data-aos="fade-up">',
    '/<div\s+class="faq-item">/' => '<div class="faq-item" data-aos="fade-up">',
    '/<div\s+class="about-text-content">/' => '<div class="about-text-content" data-aos="fade-right">',
    '/<div\s+class="about-image-wrapper">/' => '<div class="about-image-wrapper" data-aos="fade-left">',
    '/<div\s+class="hero-content">/' => '<div class="hero-content" data-aos="zoom-in" data-aos-duration="1000">',
    '/<div\s+class="location-header">/' => '<div class="location-header" data-aos="fade-down">',
    '/<div\s+class="services-header">/' => '<div class="services-header" data-aos="fade-down">',
    '/<div\s+class="why-content">/' => '<div class="why-content" data-aos="fade-left">',
    '/<div\s+class="why-image-wrapper">/' => '<div class="why-image-wrapper" data-aos="fade-right">',
    '/<div\s+class="journey-header">/' => '<div class="journey-header" data-aos="fade-down">',
    '/<form\s+class="journey-form"/' => '<form class="journey-form" data-aos="fade-up" data-aos-delay="200"',
    
    // about-us.blade.php
    '/<div\s+class="mission-content">/' => '<div class="mission-content" data-aos="fade-right">',
    '/<div\s+class="mission-image-wrapper">/' => '<div class="mission-image-wrapper" data-aos="fade-left">',
    '/<div\s+class="leaders-header">/' => '<div class="leaders-header" data-aos="fade-down">',
    '/<div\s+class="leader-card">/' => '<div class="leader-card" data-aos="fade-up">',
    '/<div\s+class="leader-card reverse-layout">/' => '<div class="leader-card reverse-layout" data-aos="fade-up" data-aos-delay="200">',
    '/<div\s+class="stat-item">/' => '<div class="stat-item" data-aos="zoom-in">',
    '/<div\s+class="ph-image-wrapper">/' => '<div class="ph-image-wrapper" data-aos="fade-right">',
    '/<div\s+class="ph-content">/' => '<div class="ph-content" data-aos="fade-left">',
    
    // Services / other pages
    '/<div\s+class="service-content">/' => '<div class="service-content" data-aos="fade-left">',
    '/<div\s+class="service-image-wrapper">/' => '<div class="service-image-wrapper" data-aos="fade-right">',
    '/<div\s+class="contact-form-container">/' => '<div class="contact-form-container" data-aos="fade-left">',
    '/<div\s+class="contact-info">/' => '<div class="contact-info" data-aos="fade-right">',
    
    // Process sections
    '/<div\s+class="process-step">/' => '<div class="process-step" data-aos="fade-up">',
];

foreach ($files as $file) {
    $path = $file->getPathname();
    
    // Ignore layouts so we don't mess up headers/footers with fade-ins that look weird
    if (strpos($path, 'layouts') !== DIRECTORY_SEPARATOR . 'layouts' && strpos($path, 'layouts') !== false) {
        continue; 
    }
    // Also explicitly ignore layouts just to be safe
    if(basename(dirname($path)) === 'layouts') continue;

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

<?php
/**
 * Dynamic Sitemap Generator for The Hanudharaa
 * Ye file XML format mein output deti hai.
 * Isme static HTML pages + WordPress blog posts dono shamil hain.
 */

// 1. XML Header Set Karein
header("Content-Type: application/xml; charset=utf-8");

// 2. WordPress Functions Load Karein (blog folder se)
require_once('blog/wp-load.php');

// 3. Yahan apni static HTML pages ki list daalein
// (Jo URLs aapki Laravel/HTML website par hain)
$staticPages = array(
    array(
        'url' => 'https://thehanudharaa.com/',
        'lastmod' => '2026-07-16',
        'changefreq' => 'weekly',
        'priority' => '1.0'
    ),
    array(
        'url' => 'https://thehanudharaa.com/blog',
        'lastmod' => '2026-07-16',
        'changefreq' => 'daily',
        'priority' => '0.9'
    ),
    array(
        'url' => 'https://thehanudharaa.com/terms-and-conditions',
        'lastmod' => '2026-07-16',
        'changefreq' => 'yearly',
        'priority' => '0.3'
    ),
    array(
        'url' => 'https://thehanudharaa.com/privacy-policy',
        'lastmod' => '2026-07-16',
        'changefreq' => 'yearly',
        'priority' => '0.3'
    ),
    // Aap yahan aur bhi static pages add kar sakte hain
);

// 4. WordPress se Latest Posts Nikalein
$args = array(
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => 1000,
    'orderby'        => 'date',
    'order'          => 'DESC',
);
$posts = get_posts($args);

// 5. XML Output Shuru Karein
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

// 6. Static Pages Add Karein
foreach ($staticPages as $page) {
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($page['url']) . "</loc>\n";
    echo "    <lastmod>" . $page['lastmod'] . "</lastmod>\n";
    echo "    <changefreq>" . $page['changefreq'] . "</changefreq>\n";
    echo "    <priority>" . $page['priority'] . "</priority>\n";
    echo "  </url>\n";
}

// 7. Blog Posts Add Karein
foreach ($posts as $post) {
    $postUrl  = get_permalink($post->ID);
    $postDate = get_the_date('Y-m-d', $post->ID);
    
    echo "  <url>\n";
    echo "    <loc>" . htmlspecialchars($postUrl) . "</loc>\n";
    echo "    <lastmod>" . $postDate . "</lastmod>\n";
    echo "    <changefreq>weekly</changefreq>\n";
    echo "    <priority>0.8</priority>\n";
    echo "  </url>\n";
}

// 8. XML Close Karein
echo '</urlset>';
?>
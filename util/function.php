<?php
include_once __DIR__. "/../config/connect.php";

if (session_status() === PHP_SESSION_NONE && !headers_sent()) {
    // Prevent default session from sending anti-SEO no-cache headers on public pages
    session_cache_limiter('');
}

/**
 * Answer a missing page with a real 404 at the requested URL. Redirecting to
 * /404.php or the homepage makes Search Console report "Soft 404" or
 * "Page with redirect" instead of a clean "Not found".
 */
if (!function_exists('nw_send_404')) {
  function nw_send_404(): void
  {
    global $conn, $site;
    if (!headers_sent()) {
      http_response_code(404);
    }
    include __DIR__ . '/../404.php';
    exit();
  }
}

/**
 * Answer a temporary database failure with 503 + Retry-After so Google retries
 * later instead of following a redirect to a page that does not exist.
 */
if (!function_exists('nw_send_503')) {
  function nw_send_503(): void
  {
    if (!headers_sent()) {
      http_response_code(503);
      header('Retry-After: 600');
    }
    echo 'Service temporarily unavailable. Please try again in a few minutes.';
    exit();
  }
}

// Safely escape a string for use inside a hand-built JSON-LD string value.
// addslashes() produces \' which is not a valid JSON escape and breaks
// structured data (Google Search Console: "Bad escape sequence in string").
function json_ld_esc($value) {
    return substr(json_encode((string) $value, JSON_UNESCAPED_UNICODE), 1, -1);
}

// get category
function get_category() {
    global $conn;

    $sql = "SELECT * FROM `categories` WHERE status = 1";
    $res = mysqli_query($conn, $sql);

    $categories = [];

    if ($res && mysqli_num_rows($res) > 0) {
        while ($row = mysqli_fetch_assoc($res)) {
            $categories[] = $row;
        }
    }

    return $categories;
}

// get abouts 
function fetch_about()
{
    global $conn;

    $sql = "SELECT * FROM `about_us`";
    $sql_query = $conn->query($sql);

    if ($sql_query && $sql_query->num_rows > 0) {
        $result = $sql_query->fetch_assoc();

        return [
            'title' => $result['title'] ?? '',
            'content' => $result['content'] ?? '',
            'image' => $result['image_url'] ?? ''
        ];
    } else {
        return [
            'title' => '',
            'content' => 'No about us record found.',
            'image' => ''
        ];
    }
}

// logo 
function get_logo()
{
    global $conn;

    $sql_logo = "SELECT * FROM `logos` order by id desc limit 1";
    $re_logo = mysqli_query($conn, $sql_logo);
    if (mysqli_num_rows($re_logo)) {
        $row = mysqli_fetch_assoc($re_logo);

        return "admin/uploads/" . $row['logo_path'];
    }

    // return "assets/img/logo/logo1.png";
}

// fetch banners 
function fetch_banner()
{
    global $conn;

    $banners = [];
    $sql_banner = "SELECT * FROM `banners` WHERE status = 1";
    $res_banner = mysqli_query($conn, $sql_banner);

    if ($res_banner) {
        while ($row_banner = mysqli_fetch_assoc($res_banner)) {
            $banners[] = $row_banner;
        }
    }

    return $banners;
}


// get contact us page 
function contact_us()
{
    global $conn;

    if (!$conn || !$conn->ping()) {
        // Connection is not available or already closed
        return null;
    }

    $query = "SELECT * FROM `contacts` LIMIT 1";
    $sql_query = $conn->query($query);

    if ($sql_query && $sql_query->num_rows > 0) {
        $result = $sql_query->fetch_assoc();

        return [
            'phone' => $result['phone'] ?? '',
            'wp_number' => $result['wp_number'] ?? '',
            'telephone' => $result['telephone'] ?? '',
            'address' => $result['address'] ?? '',
            'address2' => $result['address2'] ?? '',
            'email' => $result['email'] ?? '',
            'contact_email' => $result['contact_email'] ?? '',
            'facebook' => $result['facebook'] ?? '',
            'instagram' => $result['instagram'] ?? '',
            'twitter' => $result['twitter'] ?? '',
            'linkdin' => $result['linkdin'] ?? '',
            'github' => $result['github'] ?? '',
            'devto' => $result['devto'] ?? '',
            'hashnode' => $result['hashnode'] ?? '',
            'discord' => $result['discord'] ?? '',
            'producthunt' => $result['producthunt'] ?? '',
            'google_review' => $result['google_review'] ?? '',
            'map' => $result['map'] ?? ''
        ];
    }

    return null; // Or return [] if you prefer
}


// get gallery images 
function get_gallery()
{
    global $conn;

    $sql = "SELECT * FROM `gallery`";
    $sql_query = $conn->query($sql);

    $images = [];

    if ($sql_query && $sql_query->num_rows > 0) {
        while ($result = $sql_query->fetch_assoc()) {
            $images[] = "admin/" . ($result['image_path'] ?? '');
        }
    }

    return $images; // returns an empty array if no records
}


// get products for home page
function get_services(): array
{
    global $conn;

    $sql_pro = "SELECT * FROM `products` WHERE status = 1";
    $res_pro = mysqli_query($conn, $sql_pro);

    $products = [];

    if ($res_pro) {
        while ($row_pro = mysqli_fetch_assoc($res_pro)) {
            $products[] = $row_pro;
        }
    }

    return $products; // returns an array of 6 latest active products
}

function get_sub_category($limit)
{
    global $conn;
    $sub_category = [];

    // Use prepared statement to prevent SQL injection
    $sql = "SELECT * FROM `sub_categories` WHERE `parent_id` = 56019 limit $limit"; // Assuming it's a boolean/bit field

    $result = mysqli_query($conn, $sql);

    if (!$result) {
        // Log error or handle it appropriately
        error_log("Database error: " . mysqli_error($conn));
        return $sub_category; // Return empty array on error
    }

    while ($row = mysqli_fetch_assoc($result)) {
        $sub_category[] = $row;
    }

    return $sub_category;
}

// fetching trending product 
function get_trending_product(){
    global $conn;

    $sql = "SELECT * FROM `products` where `trending` = 1 order by id desc limit 8";
    $res = mysqli_query($conn, $sql);

    
    if (!$res) {
        nw_send_503(); 
                exit(); 
    }

    $trendingProducts = []; // ✅ Initialize the array before using
    while ($row = mysqli_fetch_assoc($res)) {
        $trendingProducts[] = $row;
    }

    return $trendingProducts; // ✅ Return the result
}

// blog fetch for home page 
function get_blog_home()
{
    global $conn;

    $sql_blog = "SELECT * FROM `blogs` order by id desc limit 3";
    $res_blog = mysqli_query($conn, $sql_blog);

    if (!$res_blog) {
        nw_send_503(); // ✅ Remove spaces around colon
        exit(); // ✅ Always add exit after header redirect
    }

    $blog = []; // ✅ Initialize the array before using
    while ($row = mysqli_fetch_assoc($res_blog)) {
        $blog[] = $row;
    }

    return $blog; // ✅ Return the result
}


// blog fetch for blog page 
function get_blog($limit)
{
    global $conn;

    $sql_blog = "SELECT * FROM `blogs` order by created_at desc limit $limit";
    $res_blog = mysqli_query($conn, $sql_blog);

    if (!$res_blog) {
        nw_send_503(); // ✅ Remove spaces around colon
        exit(); // ✅ Always add exit after header redirect
    }

    $blog = []; // ✅ Initialize the array before using
    while ($row = mysqli_fetch_assoc($res_blog)) {
        $blog[] = $row;
    }

    return $blog; // ✅ Return the result
}

// blog details fetch 
function fetch_blog_detail($slug)
{
    global $conn;
    global $site;

    $blog_slug = mysqli_real_escape_string($conn, $slug);
    // die($slug);

    $sql_blog = "SELECT * FROM `blogs` WHERE `slug_url` = '$blog_slug' LIMIT 1";
    $res_blog = mysqli_query($conn, $sql_blog);

    if (!$res_blog) {
        nw_send_503();
        exit();
    }

    $blog_det = mysqli_fetch_assoc($res_blog);

    if (!$blog_det) {
        nw_send_404();
        exit();
    }

    return $blog_det;
}

// portfolio function 
function get_portfolio(){
    global $conn;

    // Corrected SQL query - LIMIT comes after WHERE clause
    $sql_foot = "SELECT * FROM `products` WHERE `pro_cate` = '30797' order by id desc LIMIT 20";
    $res_foot = mysqli_query($conn, $sql_foot);

    $product = [];

    if (!$res_foot) {
        // More detailed error information for debugging
        die("Query failed: " . mysqli_error($conn));
    }
    
    while ($row = mysqli_fetch_assoc($res_foot)) {
        $product[] = $row;
    }
    
    return $product;
}
// product page fetch product 
function fetch_product_page()
{
    global $conn;

    if (!isset($_GET['alias'])) {
        header("Location: index.php");
        exit();
    }

    $alias = mysqli_real_escape_string($conn, $_GET['alias']);

    // Get subcategory information
    $sql1 = "SELECT * FROM `sub_categories` WHERE `slug_url` = '$alias'";
    $res = mysqli_query($conn, $sql1);

    if (!$res || mysqli_num_rows($res) == 0) {
        nw_send_404();
        exit();
    }

    $sub_cat = mysqli_fetch_assoc($res);
    $pro_sub_cate = $sub_cat['cate_id'];
    $_SESSION['sub_cat_name'] = $sub_cat['categories'];
    $meta_title = $sub_cat['meta_title'];
    $meta_key = $sub_cat['meta_key'];
    $meta_desc = $sub_cat['meta_desc'];

}

function fetch_product_details($cate_id)
{
    global $conn;

    // if (!isset($_GET['alias']) || empty($_GET['alias'])) {
    //     die("Invalid product URL. Alias parameter is missing.");
    // }

    // $alias = mysqli_real_escape_string($conn, $_GET['alias']);

    $sql = "SELECT * FROM `products` WHERE `pro_sub_cate` = '$cate_id' LIMIT 1";
    $result = mysqli_query($conn, $sql);

    if ($result && $row = mysqli_fetch_assoc($result)) {
        return [
            'pro_name' => $row['pro_name'] ?? '',
            'short_desc' => $row['short_desc'] ?? '',
            'description' => $row['description'] ?? '',
            'pro_sub_cate' => $row['pro_sub_cate'] ?? '',
            'pro_img' => $row['pro_img'],
            'slug_url' => $row['slug_url'] ?? '',
            'mrp' => $row['mrp']?? '00',
            'selling_price' => $row['selling_price']?? '00',
            'meta_title' => $row['meta_title'] ?? '',
            'meta_desc' => $row['meta_desc'] ?? '',
            'meta_key' => $row['meta_key'] ?? ''
        ];
    } else {
        // If product not found, return default values
        return [
            'pro_name' => 'No Product Available',
            'short_desc' => '',
            'description' => '',
            'pro_sub_cate' => '',
            'pro_img' => 'image/product-not-found.gif',
            'slug_url' => '',
            'meta_title' => 'Product Not Found',
            'meta_desc' => '',
            'meta_key' => ''
        ];
    }
}


// footer product 
function footer_product()
{
    global $conn;

    $sql_foot = "SELECT * FROM `products` limit 8";
    $res_foot = mysqli_query($conn, $sql_foot);

    $product = [];

    if (!$res_foot) {
        nw_send_503();
    }
    while ($row = mysqli_fetch_assoc($res_foot)) {
        if (!$row) {
            nw_send_404();
        } else {
            $product[] = $row;
        }
    }
    return $product;
}

function testimonial(){
    global $conn;

    $sql_test = "SELECT * FROM `testimonials` ";
    $res_test = mysqli_query($conn, $sql_test);

    $test = [];

    if(!$res_test){
        nw_send_503();
    }else{
        while($row = mysqli_fetch_assoc($res_test)){
            if(!$row){
                nw_send_404();
            }else{
                $test[] = $row;
            }
        }
    }
    return $test;
}



// ── Recent published blogs for sidebar ────────────────────────────────────
function get_recent_blogs($limit = 4)
{
    global $conn;

    $limit    = intval($limit);
    $sql_blog = "SELECT `id`, `title`, `slug_url`, `image`, `author`, `created_at`, `meta_description`
                 FROM `blogs`
                 WHERE `status` = 'published'
                 ORDER BY `created_at` DESC
                 LIMIT $limit";
    $res_blog = mysqli_query($conn, $sql_blog);

    $posts = [];
    if ($res_blog) {
        while ($row = mysqli_fetch_assoc($res_blog)) {
            $posts[] = $row;
        }
    }
    return $posts;
}

// ── Approved comments for a specific blog post ────────────────────────────
function get_blog_comments($slug)
{
    global $conn;

    $stmt = $conn->prepare("SELECT * FROM `blog_comments` WHERE `blog_slug` = ? AND `status` = 'approved' ORDER BY `created_at` ASC");
    if (!$stmt) {
        return [];
    }
    $stmt->bind_param('s', $slug);
    $stmt->execute();
    $res = $stmt->get_result();

    $comments = [];
    if ($res) {
        while ($row = $res->fetch_assoc()) {
            $comments[] = $row;
        }
    }
    $stmt->close();
    return $comments;
}

// ── Aggregate tags from all published posts (top N by frequency) ──────────
function get_all_blog_tags($top = 15)
{
    global $conn;

    $sql = "SELECT `tags` FROM `blogs` WHERE `status` = 'published' AND `tags` != ''";
    $res = mysqli_query($conn, $sql);

    $freq = [];
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $raw = preg_split('/[,;\|]+/', $row['tags']);
            foreach ($raw as $tag) {
                $tag = trim($tag);
                if ($tag !== '') {
                    $freq[$tag] = ($freq[$tag] ?? 0) + 1;
                }
            }
        }
    }
    arsort($freq);
    return array_slice(array_keys($freq), 0, intval($top));
}

// ── Real portfolio project count (same filter as get_portfolio) ───────────
function count_portfolio_projects()
{
    global $conn;

    $sql = "SELECT COUNT(*) AS total FROM `products` WHERE `pro_cate` = '30797'";
    $res = mysqli_query($conn, $sql);

    if (!$res) {
        return 0;
    }
    $row = mysqli_fetch_assoc($res);
    return intval($row['total'] ?? 0);
}

// ── Years in business / experience, computed from August 2022 (avoids stale hardcoded stat) ──
function years_in_business($foundingYear = 2022, $foundingMonth = 8)
{
    $foundingDate = new DateTime(sprintf('%04d-%02d-01', $foundingYear, $foundingMonth));
    $now = new DateTime();
    $diff = $now->diff($foundingDate);
    return max(1, $diff->y);
}

// ── Real average client rating, computed from the testimonials table ──
function average_client_rating()
{
    global $conn;

    $sql = "SELECT AVG(rating) AS avg_rating, COUNT(*) AS total FROM `testimonials` WHERE rating IS NOT NULL";
    $res = mysqli_query($conn, $sql);

    if (!$res) {
        return ['avg' => 0, 'count' => 0];
    }
    $row = mysqli_fetch_assoc($res);
    return [
        'avg' => $row['total'] > 0 ? round($row['avg_rating'], 1) : 0,
        'count' => intval($row['total'] ?? 0),
    ];
}

// ── Testimonial Video & Google Helpers ──
function get_youtube_id($url) {
    if (empty($url)) return null;
    if (preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/|youtube\.com\/shorts\/)([a-zA-Z0-9_-]{11})/i', $url, $matches)) {
        return $matches[1];
    }
    return null;
}

function get_video_embed_url($url) {
    if (empty($url)) return '';
    $yt_id = get_youtube_id($url);
    if ($yt_id) {
        return "https://www.youtube.com/embed/{$yt_id}?autoplay=1&rel=0";
    }
    if (preg_match('/loom\.com\/(?:share|embed)\/([a-zA-Z0-9]+)/i', $url, $matches)) {
        return "https://www.loom.com/embed/" . $matches[1] . "?autoplay=1";
    }
    if (preg_match('/vimeo\.com\/(?:video\/)?([0-9]+)/i', $url, $matches)) {
        return "https://player.vimeo.com/video/" . $matches[1] . "?autoplay=1";
    }
    return $url;
}

function get_video_thumbnail_url($video_url, $custom_thumbnail = '', $site = '') {
    if (!empty($custom_thumbnail)) {
        return (strpos($custom_thumbnail, 'http') === 0) ? $custom_thumbnail : $site . 'uploads/testimonials/' . $custom_thumbnail;
    }
    $yt_id = get_youtube_id($video_url);
    if ($yt_id) {
        return "https://img.youtube.com/vi/{$yt_id}/hqdefault.jpg";
    }
    return $site . 'assets/img/preview.png';
}
?>
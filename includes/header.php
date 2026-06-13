<?php
// Default values
$page_title = isset($page_title) ? $page_title : 'UltraCam - Best CCTV Security Camera Company in Pakistan';
$page_description = isset($page_description) ? $page_description : 'UltraCam is Pakistan\'s leading CCTV security camera company providing professional installation, 24/7 monitoring, and surveillance solutions in Karachi, Lahore, Islamabad.';
$page_keywords = isset($page_keywords) ? $page_keywords : 'CCTV cameras Pakistan, security cameras Karachi, CCTV installation Lahore, surveillance Islamabad, home security Pakistan';
$page_url = isset($page_url) ? $page_url : '';
$page_image = isset($page_image) ? $page_image : 'images/og-image.jpg';
$body_class = isset($body_class) ? $body_class : '';
$current_page = isset($current_page) ? $current_page : '';

// Site config
$site_name = 'UltraCam';
$site_phone = '+92 321 1234567';
$site_phone_raw = '+923211234567';
$site_email = 'info@ultracam.pk';
$site_address = 'Office 12, Block C, Gulberg III, Lahore, Pakistan';
$site_city = 'Lahore';
$site_country = 'Pakistan';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Meta -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($page_keywords); ?>">
    <meta name="author" content="UltraCam Pakistan">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">
    <meta name="geo.region" content="PK">
    <meta name="geo.placename" content="<?php echo $site_city; ?>">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta property="og:image" content="<?php echo $page_image; ?>">
    <meta property="og:url" content="<?php echo $page_url; ?>">
    <meta property="og:site_name" content="<?php echo $site_name; ?>">
    <meta property="og:locale" content="en_PK">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($page_title); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($page_description); ?>">
    <meta name="twitter:image" content="<?php echo $page_image; ?>">

    <!-- Canonical URL -->
    <?php if($page_url): ?>
    <link rel="canonical" href="<?php echo $page_url; ?>">
    <?php endif; ?>

    <!-- Page Title -->
    <title><?php echo htmlspecialchars($page_title); ?></title>

    <!-- Favicon Icon -->
    <link rel="shortcut icon" type="image/x-icon" href="images/favicon.png">
    <link rel="apple-touch-icon" sizes="180x180" href="images/favicon.png">

    <!-- Preconnect -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

    <!-- CSS Files -->
    <link href="css/bootstrap.min.css" rel="stylesheet" media="screen">
    <link href="css/slicknav.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/swiper-bundle.min.css">
    <link href="css/all.min.css" rel="stylesheet" media="screen">
    <link href="css/animate.css" rel="stylesheet">
    <link rel="stylesheet" href="css/magnific-popup.css">
    <link rel="stylesheet" href="css/mousecursor.css">
    <link href="css/custom.css" rel="stylesheet" media="screen">

    <!-- JSON-LD Structured Data -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "LocalBusiness",
        "name": "UltraCam - CCTV Security Solutions Pakistan",
        "image": "images/logo.svg",
        "telephone": "<?php echo $site_phone; ?>",
        "email": "<?php echo $site_email; ?>",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Office 12, Block C, Gulberg III",
            "addressLocality": "Lahore",
            "addressRegion": "Punjab",
            "postalCode": "54000",
            "addressCountry": "PK"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": "31.5204",
            "longitude": "74.3587"
        },
        "url": "<?php echo $page_url; ?>",
        "priceRange": "$$",
        "openingHoursSpecification": {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": ["Monday","Tuesday","Wednesday","Thursday","Friday","Saturday"],
            "opens": "09:00",
            "closes": "18:00"
        },
        "areaServed": ["Lahore","Karachi","Islamabad","Rawalpindi","Faisalabad","Multan","Peshawar"],
        "serviceArea": {
            "@type": "Country",
            "name": "Pakistan"
        }
    }
    </script>
</head>
<body<?php echo $body_class ? ' class="' . $body_class . '"' : ''; ?>>

    <!-- Preloader Start -->
    <div class="preloader">
        <div class="loading-container">
            <div class="loading"></div>
            <div id="loading-icon"><img src="images/loader.svg" alt=""></div>
        </div>
    </div>
    <!-- Preloader End -->

    <!-- Header Start -->
    <header class="main-header">
        <div class="header-sticky">
            <nav class="navbar navbar-expand-lg">
                <div class="container">
                    <!-- Logo Start -->
                    <a class="navbar-brand" href="/">
                        <img src="images/logo.svg" alt="UltraCam - CCTV Security Pakistan">
                    </a>
                    <!-- Logo End -->

                    <!-- Main Menu Start -->
                    <div class="collapse navbar-collapse main-menu">
                        <div class="nav-menu-wrapper">
                            <ul class="navbar-nav mr-auto" id="menu">
                                <li class="nav-item<?php echo $current_page === 'home' ? ' active' : ''; ?>">
                                    <a class="nav-link" href="/">Home</a>
                                </li>
                                <li class="nav-item<?php echo $current_page === 'about' ? ' active' : ''; ?>">
                                    <a class="nav-link" href="about">About Us</a>
                                </li>
                                <li class="nav-item<?php echo $current_page === 'services' ? ' active' : ''; ?>">
                                    <a class="nav-link" href="services">Services</a>
                                </li>
                                <li class="nav-item<?php echo $current_page === 'projects' ? ' active' : ''; ?>">
                                    <a class="nav-link" href="projects">Projects</a>
                                </li>
                                <li class="nav-item<?php echo $current_page === 'blog' ? ' active' : ''; ?>">
                                    <a class="nav-link" href="blog">Blog</a>
                                </li>
                                <li class="nav-item submenu">
                                    <a class="nav-link" href="javascript:void(0)">Pages</a>
                                    <ul>
                                        <li class="nav-item"><a class="nav-link" href="service-single">Service Details</a></li>
                                        <li class="nav-item"><a class="nav-link" href="blog-single">Blog Details</a></li>
                                        <li class="nav-item"><a class="nav-link" href="project-single">Project Details</a></li>
                                        <li class="nav-item"><a class="nav-link" href="team">Our Team</a></li>
                                        <li class="nav-item"><a class="nav-link" href="team-single">Team Details</a></li>
                                        <li class="nav-item"><a class="nav-link" href="testimonials">Testimonials</a></li>
                                        <li class="nav-item"><a class="nav-link" href="image-gallery">Image Gallery</a></li>
                                        <li class="nav-item"><a class="nav-link" href="video-gallery">Video Gallery</a></li>
                                        <li class="nav-item"><a class="nav-link" href="faqs">FAQs</a></li>
                                    </ul>
                                </li>
                                <li class="nav-item<?php echo $current_page === 'contact' ? ' active' : ''; ?>">
                                    <a class="nav-link" href="contact">Contact Us</a>
                                </li>
                            </ul>
                        </div>

                        <!-- Header Btn Start -->
                        <div class="header-btn">
                            <a href="contact" class="btn-default">get a quote</a>
                        </div>
                        <!-- Header Btn End -->
                    </div>
                    <!-- Main Menu End -->
                    <div class="navbar-toggle"></div>
                </div>
            </nav>
            <div class="responsive-menu"></div>
        </div>
    </header>
    <!-- Header End -->

<?php

$current = $activePage ?? '';

function navActive(array $pages, string $current): string
{
    return in_array($current, $pages, true) ? 'active' : '';
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="theme-color" content="#250C77">
    <meta name="color-scheme" content="light">

    <meta name="description" content="Solowandar Shipping & Logistics Pvt. Ltd. – freight, transport and supply-chain coordination.">

    <title>
        <?= htmlspecialchars(
            $pageTitle ?? 'Solowandar Shipping & Logistics Pvt. Ltd.',
            ENT_QUOTES,
            'UTF-8'
        ) ?>
    </title>

    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Manrope:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- BOOTSTRAP CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- BOOTSTRAP ICONS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- AOS ANIMATION -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">

    <!-- CUSTOM CSS -->
    <link rel="stylesheet" href="assets/style.css">
    <link rel="stylesheet" href="assets/animations.css">

    <!-- GSAP -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js"></script>

</head>

<body>

<!-- =========================================
     HEADER & NAVIGATION
========================================= -->

<header class="site-header">

    <nav class="navbar navbar-expand-lg navbar-dark solowandar-navbar">

        <div class="container nav-wrap">

            <!-- WEBSITE LOGO -->

            <a class="brand navbar-brand" href="index.php">

                <img
                    src="assets/images/logo.png"
                    alt="Solowandar Shipping and Logistics Pvt. Ltd."
                    class="site-logo"
                >

            </a>


            <!-- MOBILE MENU BUTTON -->

            <button
                class="navbar-toggler menu-toggle"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#mainNavigation"
                aria-controls="mainNavigation"
                aria-expanded="false"
                aria-label="Toggle navigation"
            >

                <span class="navbar-toggler-icon"></span>

            </button>


            <!-- NAVIGATION MENU -->

            <div class="collapse navbar-collapse" id="mainNavigation">

                <ul class="navbar-nav main-nav ms-auto align-items-lg-center">


                    <!-- HOME -->

                    <li class="nav-item">

                        <a
                            class="nav-link <?= $current === 'home' ? 'active' : '' ?>"
                            href="index.php"
                        >
                            Home
                        </a>

                    </li>


                      <li class="nav-item">

                        <a
                            class="nav-link <?= $current === 'about' ? 'active' : '' ?>"
                            href="about.php"
                        >
                            About Us
                        </a>

                    </li>


                    <!-- COMPANY DROPDOWN -->

                    <li class="nav-item dropdown">

                        <a
                            class="nav-link dropdown-toggle <?= navActive(['about', 'careers', 'faq'], $current) ?>"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                        >
                            Company
                        </a>

                        <ul class="dropdown-menu">

                        

                            <li>
                                <a class="dropdown-item" href="careers.php">
                                    Careers
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="faq.php">
                                    FAQs
                                </a>
                            </li>

                        </ul>

                    </li>


                    <!-- OUR SERVICES DROPDOWN -->

                    <li class="nav-item dropdown">

                        <a
                            class="nav-link dropdown-toggle <?= navActive(['services', 'air-freight', 'sea-freight', 'road-transport', 'warehousing'], $current) ?>"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                        >
                            Our Services
                        </a>

                        <ul class="dropdown-menu">

                            <li>
                                <a class="dropdown-item" href="services.php">
                                    All Services
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="air-freight.php">
                                    Air Freight
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="sea-freight.php">
                                    Sea Freight
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="road-transport.php">
                                    Road Transport
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="warehousing.php">
                                    Warehousing
                                </a>
                            </li>



                             <li>
                                <a class="dropdown-item" href="freight-forwarding.php">
                                    Freight Forwarding
                                </a>  
                            </li>

                             <li>
                                <a class="dropdown-item" href="stevedoring.php">
                                    Stevedoring
                                </a>
                            </li>

                             <li>
                                <a class="dropdown-item" href="stevedoring-shipping.php">
                                    Stevedoring and Shipping
                                </a>
                            </li>

                        </ul>

                    </li>


                    <!-- SHIPPING TOOLS DROPDOWN -->

                    <li class="nav-item dropdown">

                        <a
                            class="nav-link dropdown-toggle <?= navActive(['customs', 'tracking'], $current) ?>"
                            href="#"
                            role="button"
                            data-bs-toggle="dropdown"
                            aria-expanded="false"
                        >
                            Shipping Tools
                        </a>

                        <ul class="dropdown-menu">

                            <li>
                                <a class="dropdown-item" href="customs.php">
                                    Customs Clearance
                                </a>
                            </li>

                            <li>
                                <a class="dropdown-item" href="tracking.php">
                                    Track Shipment
                                </a>
                            </li>

                        </ul>

                    </li>


                    <!-- CONTACT -->

                    <li class="nav-item">

                        <a
                            class="nav-link <?= $current === 'contact' ? 'active' : '' ?>"
                            href="contact.php"
                        >
                            Contact
                        </a>

                    </li>

                </ul>


                <!-- GET A QUOTE BUTTON -->

                <a class="nav-cta ms-lg-3" href="contact.php">

                    Get a Quote

                    <span>↗</span>

                </a>

                <!-- LANGUAGE SWITCHER -->
                <div class="language-item">
                    <div class="language-switcher">
                        <button class="language-toggle" id="languageToggle" type="button" aria-expanded="false" aria-haspopup="true">
                            <span class="globe-icon"><i class="bi bi-globe2"></i></span>
                            <span id="currentLanguage">EN</span>
                        </button>
                        <div class="language-menu" id="languageMenu" role="menu">
                            <button type="button" data-lang="en" data-label="EN">English <span>EN</span></button>
                            <button type="button" data-lang="hi" data-label="HI">हिन्दी <span>HI</span></button>
                            <button type="button" data-lang="fr" data-label="FR">French <span>FR</span></button>
                            <button type="button" data-lang="es" data-label="ES">Spanish <span>ES</span></button>
                            <button type="button" data-lang="zh-TW" data-label="ZH">Chinese (Traditional) <span>ZH</span></button>
                            <button type="button" data-lang="ta" data-label="TA">தமிழ் <span>TA</span></button>
                            <button type="button" data-lang="te" data-label="TE">తెలుగు <span>TE</span></button>
                        </div>
                    </div>
                </div>


            </div>

        </div>

    </nav>

</header>

<!-- GOOGLE TRANSLATE -->
<div id="google_translate_element" class="translate-widget" aria-hidden="true"></div>

<!-- MAIN CONTENT START -->
<main class="page-bg-circles">

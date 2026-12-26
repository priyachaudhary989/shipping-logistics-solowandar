
<?php

$pageTitle = 'Logistics Services Built Around Your Cargo | Solowandar Shipping & Logistics';
$activePage = 'services';

include __DIR__ . '/includes/header.php';

/* LOCAL IMAGE PAIR FUNCTION */
function servicePhotoPair($image1, $image2, $caption1 = 'Connected logistics', $caption2 = 'Moving business forward')
{
    $imagePath = 'assets/images/';

    ?>

    <div class="section-photo-pair reveal">

        <figure class="section-photo photo-main">

            <img
                loading="lazy"
                src="<?php echo $imagePath . $image1; ?>"
                alt="Freight and logistics operations"
            >

            <figcaption>
                <?php echo $caption1; ?> <span>01</span>
            </figcaption>

        </figure>

        <figure class="section-photo photo-side">

            <img
                loading="lazy"
                src="<?php echo $imagePath . $image2; ?>"
                alt="Cargo movement and supply chain"
            >

            <figcaption>
                <?php echo $caption2; ?> <span>02</span>
            </figcaption>

        </figure>

    </div>

    <?php
}
?>

<!-- SERVICES HERO SECTION -->
<section class="page-hero">

    <div class="container">

        <div class="eyebrow dark">
            <span></span>SOLUTIONS THAT MOVE BUSINESS
        </div>

        <h1>Logistics Services Built Around Your Cargo</h1>

        <p>
            From freight movement to storage and clearance coordination,
            explore services that can support your supply chain.
        </p>

        <div class="breadcrumbs">
            <a href="index.php">Home</a> / Our Services
        </div>

    </div>

</section>


<!-- MAIN SERVICES SECTION -->
<section class="section">

    <div class="container">

        <div class="section-heading">

            <div class="eyebrow dark">
                <span></span>
                WHAT WE DO
            </div>

            <h2>Practical support at every step.</h2>

            <p>
                Every shipment is different. Tell us what you are moving
                and we can discuss the most suitable next steps.
            </p>

        </div>


        <!-- SERVICE CARDS -->
        <div class="feature-grid">

            <article class="feature-card">

                <div class="feature-number">01</div>

                <h3>Air Freight</h3>

                <p>
                    Air cargo coordination for urgent and
                    time-sensitive shipments.
                </p>

                <a href="air-freight.php">
                    Learn more <span>↗</span>
                </a>

            </article>


            <article class="feature-card">

                <div class="feature-number">02</div>

                <h3>Sea Freight</h3>

                <p>
                    Ocean freight support for containerised
                    and other international cargo.
                </p>

                <a href="sea-freight.php">
                    Learn more <span>↗</span>
                </a>

            </article>


            <article class="feature-card">

                <div class="feature-number">03</div>

                <h3>Road Transport</h3>

                <p>
                    Domestic and regional cargo movement by road.
                </p>

                <a href="road-transport.php">
                    Learn more <span>↗</span>
                </a>

            </article>


            <article class="feature-card">

                <div class="feature-number">04</div>

                <h3>Warehousing</h3>

                <p>
                    Storage and inventory-handling coordination
                    to support distribution.
                </p>

                <a href="warehousing.php">
                    Learn more <span>↗</span>
                </a>

            </article>


            <article class="feature-card">

                <div class="feature-number">05</div>

                <h3>Customs Clearance</h3>

                <p>
                    Documentation and customs-process coordination
                    for import and export shipments.
                </p>

                <a href="customs.php">
                    Learn more <span>↗</span>
                </a>

            </article>


            <!-- SERVICE 06 -->
            <article class="feature-card">

                <div class="feature-number">06</div>

                <h3>Stevedoring and Shipping</h3>

                <p>
                    Coordinated port operations, cargo handling and
                    shipping support for efficient cargo movement.
                </p>

                <a href="stevedoring-shipping.php">
                    Learn more <span>↗</span>
                </a>

            </article>


            <!-- SERVICE 07 -->
            <article class="feature-card">

                <div class="feature-number">07</div>

                <h3>Stevedoring</h3>

                <p>
                    Cargo loading, unloading and port-side handling
                    coordination for shipping operations.
                </p>

                <a href="stevedoring.php">
                    Learn more <span>↗</span>
                </a>

            </article>


            <!-- SERVICE 08 -->
            <article class="feature-card">

                <div class="feature-number">08</div>

                <h3>Freight Forwarding</h3>

                <p>
                    Freight planning and coordination to support
                    domestic and international shipments.
                </p>

                <a href="freight-forwarding.php">
                    Learn more <span>↗</span>
                </a>

            </article>

        </div>

    </div>


    <!-- SERVICES IMAGE SECTION -->
    <?php
    servicePhotoPair(
        'img1.png',
        'img2.png',
        'Logistics in motion',
        'Connected worldwide'
    );
    ?>

</section>


<!-- CALL TO ACTION SECTION -->
<section class="cta-band">

    <div class="container cta-inner">

        <div>

            <div class="eyebrow">
                <span></span>
                LET'S GET MOVING
            </div>

            <h2>Have a shipment to discuss?</h2>

        </div>

        <a class="btn btn-orange" href="contact.php">
            Contact Our Team ↗
        </a>

    </div>

</section>


<!-- SECTION 04: END-TO-END LOGISTICS SUPPORT -->
<section class="content-section extra-section reveal-section">

    <div class="container">

        <div class="extra-section-number">
            04 / SOLOWANDAR
        </div>

        <div class="extra-section-grid">

            <div>

                <div class="eyebrow dark">
                    <span></span>
                    LOGISTICS, MADE CLEAR
                </div>

                <h2>End-to-end logistics support</h2>

            </div>

            <div>

                <p>
                    Bring multiple shipment requirements together
                    with a coordinated service plan.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php servicePhotoPair('img3.png', 'img4.png'); ?>

</section>


<!-- SECTION 05: AIR FREIGHT -->
<section class="content-section extra-section reveal-section">

    <div class="container">

        <div class="extra-section-number">
            05 / SOLOWANDAR
        </div>

        <div class="extra-section-grid">

            <div>

                <div class="eyebrow dark">
                    <span></span>
                    LOGISTICS, MADE CLEAR
                </div>

                <h2>Air freight</h2>

            </div>

            <div>

                <p>
                    For urgent and time-sensitive cargo that needs
                    air movement planning.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php servicePhotoPair('img5.png', 'img6.png'); ?>

</section>


<!-- SECTION 06: SEA FREIGHT -->
<section class="content-section extra-section reveal-section">

    <div class="container">

        <div class="extra-section-number">
            06 / SOLOWANDAR
        </div>

        <div class="extra-section-grid">

            <div>

                <div class="eyebrow dark">
                    <span></span>
                    LOGISTICS, MADE CLEAR
                </div>

                <h2>Sea freight</h2>

            </div>

            <div>

                <p>
                    For international cargo where capacity,
                    routing and shipment planning matter.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php servicePhotoPair('img7.png', 'img8.png'); ?>

</section>


<!-- SECTION 07: ROAD TRANSPORT -->
<section class="content-section extra-section reveal-section">

    <div class="container">

        <div class="extra-section-number">
            07 / SOLOWANDAR
        </div>

        <div class="extra-section-grid">

            <div>

                <div class="eyebrow dark">
                    <span></span>
                    LOGISTICS, MADE CLEAR
                </div>

                <h2>Road transport</h2>

            </div>

            <div>

                <p>
                    For domestic movement, first-mile pickup
                    and last-mile delivery coordination.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php servicePhotoPair('img9.png', 'img10.png'); ?>

</section>


<!-- SECTION 08: WAREHOUSING -->
<section class="content-section extra-section reveal-section">

    <div class="container">

        <div class="extra-section-number">
            08 / SOLOWANDAR
        </div>

        <div class="extra-section-grid">

            <div>

                <div class="eyebrow dark">
                    <span></span>
                    LOGISTICS, MADE CLEAR
                </div>

                <h2>Warehousing</h2>

            </div>

            <div>

                <p>
                    Storage and cargo handling support to help
                    manage inventory flow.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php servicePhotoPair('img11.png', 'img12.png'); ?>

</section>


<!-- SECTION 09: CUSTOMS CLEARANCE SUPPORT -->
<section class="content-section extra-section reveal-section">

    <div class="container">

        <div class="extra-section-number">
            09 / SOLOWANDAR
        </div>

        <div class="extra-section-grid">

            <div>

                <div class="eyebrow dark">
                    <span></span>
                    LOGISTICS, MADE CLEAR
                </div>

                <h2>Customs clearance support</h2>

            </div>

            <div>

                <p>
                    Documentation coordination and process guidance
                    for import and export shipments.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php servicePhotoPair('img13.png', 'img14.png'); ?>

</section>


<!-- SECTION 10: SHIPMENT TRACKING -->
<section class="content-section extra-section reveal-section">

    <div class="container">

        <div class="extra-section-number">
            10 / SOLOWANDAR
        </div>

        <div class="extra-section-grid">

            <div>

                <div class="eyebrow dark">
                    <span></span>
                    LOGISTICS, MADE CLEAR
                </div>

                <h2>Shipment tracking</h2>

            </div>

            <div>

                <p>
                    Follow shipment progress through the tracking
                    information available from your carrier
                    or operations team.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php servicePhotoPair('img15.webp', 'img1.png'); ?>

</section>


<!-- SECTION 11: IMPORT LOGISTICS -->
<section class="content-section extra-section reveal-section">

    <div class="container">

        <div class="extra-section-number">
            11 / SOLOWANDAR
        </div>

        <div class="extra-section-grid">

            <div>

                <div class="eyebrow dark">
                    <span></span>
                    LOGISTICS, MADE CLEAR
                </div>

                <h2>Import logistics</h2>

            </div>

            <div>

                <p>
                    Coordinate the stages involved in bringing
                    goods into the destination market.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php servicePhotoPair('img2.png', 'img3.png'); ?>

</section>


<!-- SECTION 12: EXPORT LOGISTICS -->
<section class="content-section extra-section reveal-section">

    <div class="container">

        <div class="extra-section-number">
            12 / SOLOWANDAR
        </div>

        <div class="extra-section-grid">

            <div>

                <div class="eyebrow dark">
                    <span></span>
                    LOGISTICS, MADE CLEAR
                </div>

                <h2>Export logistics</h2>

            </div>

            <div>

                <p>
                    Plan dispatch readiness, documentation
                    and onward transportation.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php servicePhotoPair('img4.png', 'img5.png'); ?>

</section>


<!-- SECTION 13: MULTIMODAL MOVEMENT -->
<section class="content-section extra-section reveal-section">

    <div class="container">

        <div class="extra-section-number">
            13 / SOLOWANDAR
        </div>

        <div class="extra-section-grid">

            <div>

                <div class="eyebrow dark">
                    <span></span>
                    LOGISTICS, MADE CLEAR
                </div>

                <h2>Multimodal movement</h2>

            </div>

            <div>

                <p>
                    Combine transport modes where the cargo route
                    and schedule call for it.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php servicePhotoPair('img6.png', 'img7.png'); ?>

</section>


<!-- SECTION 14: CARGO PLANNING -->
<section class="content-section extra-section reveal-section">

    <div class="container">

        <div class="extra-section-number">
            14 / SOLOWANDAR
        </div>

        <div class="extra-section-grid">

            <div>

                <div class="eyebrow dark">
                    <span></span>
                    LOGISTICS, MADE CLEAR
                </div>

                <h2>Cargo planning</h2>

            </div>

            <div>

                <p>
                    Review dimensions, weight, handling and
                    delivery priorities before dispatch.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php servicePhotoPair('img8.png', 'img9.png'); ?>

</section>


<!-- SECTION 15: DOCUMENTATION ASSISTANCE -->
<section class="content-section extra-section reveal-section">

    <div class="container">

        <div class="extra-section-number">
            15 / SOLOWANDAR
        </div>

        <div class="extra-section-grid">

            <div>

                <div class="eyebrow dark">
                    <span></span>
                    LOGISTICS, MADE CLEAR
                </div>

                <h2>Documentation assistance</h2>

            </div>

            <div>

                <p>
                    Organise key shipment details and
                    supporting paperwork.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php servicePhotoPair('img10.png', 'img11.png'); ?>

</section>


<!-- SECTION 16: BUSINESS LOGISTICS -->
<section class="content-section extra-section reveal-section">

    <div class="container">

        <div class="extra-section-number">
            16 / SOLOWANDAR
        </div>

        <div class="extra-section-grid">

            <div>

                <div class="eyebrow dark">
                    <span></span>
                    LOGISTICS, MADE CLEAR
                </div>

                <h2>Business logistics</h2>

            </div>

            <div>

                <p>
                    Support recurring movement needs for trade
                    and distribution businesses.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php servicePhotoPair('img12.png', 'img13.png'); ?>

</section>


<!-- SECTION 17: STEVEDORING AND SHIPPING -->
<section class="content-section extra-section reveal-section">

    <div class="container">

        <div class="extra-section-number">
            17 / SOLOWANDAR
        </div>

        <div class="extra-section-grid">

            <div>

                <div class="eyebrow dark">
                    <span></span>
                    PORT & SHIPPING SERVICES
                </div>

                <h2>Stevedoring and shipping</h2>

            </div>

            <div>

                <p>
                    Coordinated port and shipping support for cargo
                    handling, vessel operations and the movement
                    of goods through shipping channels.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php servicePhotoPair('img14.png', 'img15.webp'); ?>

</section>


<!-- SECTION 18: STEVEDORING -->
<section class="content-section extra-section reveal-section">

    <div class="container">

        <div class="extra-section-number">
            18 / SOLOWANDAR
        </div>

        <div class="extra-section-grid">

            <div>

                <div class="eyebrow dark">
                    <span></span>
                    CARGO HANDLING
                </div>

                <h2>Stevedoring services</h2>

            </div>

            <div>

                <p>
                    Support for loading, unloading and handling
                    cargo at ports, helping coordinate smooth
                    cargo movement between vessels and shore.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php servicePhotoPair('img1.png', 'img2.png'); ?>

</section>


<!-- SECTION 19: FREIGHT FORWARDING -->
<section class="content-section extra-section reveal-section">

    <div class="container">

        <div class="extra-section-number">
            19 / SOLOWANDAR
        </div>

        <div class="extra-section-grid">

            <div>

                <div class="eyebrow dark">
                    <span></span>
                    GLOBAL CARGO MOVEMENT
                </div>

                <h2>Freight forwarding</h2>

            </div>

            <div>

                <p>
                    Freight forwarding coordination covering
                    shipment planning, transport arrangements
                    and documentation support for cargo movement.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php servicePhotoPair('img3.png', 'img4.png'); ?>

</section>


<!-- FOOTER -->
<?php include __DIR__ . '/includes/footer.php'; ?>

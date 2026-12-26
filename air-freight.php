
<?php

$pageTitle = 'Air Freight | Solowandar Shipping & Logistics';
$activePage = 'air-freight';

include __DIR__ . '/includes/header.php';

/* LOCAL IMAGE PAIR FUNCTION */
function airFreightPhotoPair($image1, $image2, $caption1 = 'Connected logistics', $caption2 = 'Moving business forward')
{
    $imagePath = 'assets/images/';
    ?>

    <div class="section-photo-pair reveal">

        <figure class="section-photo photo-main">

            <img
                loading="lazy"
                src="<?php echo $imagePath . $image1; ?>"
                alt="Air freight and logistics operations"
            >

            <figcaption>
                <?php echo $caption1; ?> <span>01</span>
            </figcaption>

        </figure>

        <figure class="section-photo photo-side">

            <img
                loading="lazy"
                src="<?php echo $imagePath . $image2; ?>"
                alt="Air cargo and global supply chain"
            >

            <figcaption>
                <?php echo $caption2; ?> <span>02</span>
            </figcaption>

        </figure>

    </div>

    <?php
}

?>

<!-- =========================================
     SECTION 1: AIR FREIGHT HERO
========================================= -->

<section class="page-hero">

    <div class="container">

        <div class="eyebrow dark">
            <span></span>SOLUTIONS THAT MOVE BUSINESS
        </div>

        <h1>Air Freight</h1>

        <p>
            When timing matters, air freight can help move cargo across markets with speed.
            We help coordinate shipment requirements, documentation and movement updates.
        </p>

        <div class="breadcrumbs">
            <a href="index.php">Home</a> / Air Freight
        </div>

    </div>

</section>


<!-- =========================================
     SECTION 2: WHAT WE DO
========================================= -->

<section class="section">

    <div class="container">

        <div class="section-heading">

            <div class="eyebrow dark">
                <span></span>
                WHAT WE DO
            </div>

            <h2>Practical support at every step.</h2>

            <p>
                Every shipment is different. Tell us what you are moving and
                we can discuss the most suitable next steps.
            </p>

        </div>


        <div class="feature-grid">

            <!-- FEATURE 1 -->

            <article class="feature-card">

                <div class="feature-number">01</div>

                <h3>Shipment Planning</h3>

                <p>
                    Share cargo dimensions, weight, origin, destination and
                    preferred timeline so the movement can be assessed.
                </p>

                <a href="contact.php">
                    Learn more <span>↗</span>
                </a>

            </article>


            <!-- FEATURE 2 -->

            <article class="feature-card">

                <div class="feature-number">02</div>

                <h3>Cargo Coordination</h3>

                <p>
                    Coordinate key shipment milestones and communicate
                    updates through the journey.
                </p>

                <a href="contact.php">
                    Learn more <span>↗</span>
                </a>

            </article>

        </div>

    </div>


    <!-- AIR FREIGHT IMAGES -->

    <?php
    airFreightPhotoPair(
        'img1.png',
        'img2.png',
        'Logistics in motion',
        'Connected worldwide'
    );
    ?>

</section>


<!-- =========================================
     SECTION 3: CALL TO ACTION
========================================= -->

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


<!-- =========================================
     SECTION 4: WHEN AIR FREIGHT MAKES SENSE
========================================= -->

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

                <h2>When air freight makes sense</h2>

            </div>

            <div>

                <p>
                    Air transport can support urgent, high-priority and
                    schedule-sensitive consignments.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php airFreightPhotoPair('img3.png', 'img4.png'); ?>

</section>


<!-- =========================================
     SECTION 5: AIR CARGO PLANNING
========================================= -->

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

                <h2>Air cargo planning</h2>

            </div>

            <div>

                <p>
                    Review cargo dimensions, weight, readiness and destination
                    requirements before booking.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php airFreightPhotoPair('img5.png', 'img6.png'); ?>

</section>


<!-- =========================================
     SECTION 6: AIRPORT TO AIRPORT MOVEMENT
========================================= -->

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

                <h2>Airport-to-airport movement</h2>

            </div>

            <div>

                <p>
                    Coordinate the air leg and clarify handover points
                    for your shipment.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php airFreightPhotoPair('img7.png', 'img8.png'); ?>

</section>


<!-- =========================================
     SECTION 7: DOOR TO DOOR COORDINATION
========================================= -->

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

                <h2>Door-to-door coordination</h2>

            </div>

            <div>

                <p>
                    Discuss pickup and final delivery needs alongside
                    the air movement.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php airFreightPhotoPair('img9.png', 'img10.png'); ?>

</section>


<!-- =========================================
     SECTION 8: EXPRESS CARGO REQUIREMENTS
========================================= -->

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

                <h2>Express cargo requirements</h2>

            </div>

            <div>

                <p>
                    Identify critical timelines and handling priorities
                    at enquiry stage.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php airFreightPhotoPair('img11.png', 'img12.png'); ?>

</section>


<!-- =========================================
     SECTION 9: GENERAL CARGO
========================================= -->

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

                <h2>General cargo</h2>

            </div>

            <div>

                <p>
                    Plan suitable movement for standard commercial goods,
                    subject to carrier acceptance.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php airFreightPhotoPair('img13.png', 'img14.png'); ?>

</section>


<!-- =========================================
     SECTION 10: SPECIAL HANDLING REVIEW
========================================= -->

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

                <h2>Special handling review</h2>

            </div>

            <div>

                <p>
                    Declare fragile, temperature-sensitive or regulated
                    cargo requirements in advance.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php airFreightPhotoPair('img15.webp', 'img1.png'); ?>

</section>


<!-- =========================================
     SECTION 11: EXPORT AIR FREIGHT
========================================= -->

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

                <h2>Export air freight</h2>

            </div>

            <div>

                <p>
                    Coordinate export readiness, documentation and
                    airport handover.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php airFreightPhotoPair('img2.png', 'img3.png'); ?>

</section>


<!-- =========================================
     SECTION 12: IMPORT AIR FREIGHT
========================================= -->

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

                <h2>Import air freight</h2>

            </div>

            <div>

                <p>
                    Plan arrival updates, clearance coordination and
                    onward delivery.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php airFreightPhotoPair('img4.png', 'img5.png'); ?>

</section>


<!-- =========================================
     SECTION 13: DOCUMENTATION CHECKLIST
========================================= -->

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

                <h2>Documentation checklist</h2>

            </div>

            <div>

                <p>
                    Prepare invoice, packing list and other documents
                    applicable to the shipment.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php airFreightPhotoPair('img6.png', 'img7.png'); ?>

</section>


<!-- =========================================
     SECTION 14: TRANSIT VISIBILITY
========================================= -->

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

                <h2>Transit visibility</h2>

            </div>

            <div>

                <p>
                    Track key milestones and communicate changes as
                    information becomes available.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php airFreightPhotoPair('img8.png', 'img9.png'); ?>

</section>


<!-- =========================================
     SECTION 15: PACKAGING AND LABELLING
========================================= -->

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

                <h2>Packaging and labelling</h2>

            </div>

            <div>

                <p>
                    Use suitable packaging and clear labels based on
                    cargo and carrier requirements.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php airFreightPhotoPair('img10.png', 'img11.png'); ?>

</section>


<!-- =========================================
     SECTION 16: INDUSTRIES AND USE CASES
========================================= -->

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

                <h2>Industries and use cases</h2>

            </div>

            <div>

                <p>
                    Support urgent samples, components, electronics and
                    commercial consignments where accepted.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>

    <?php airFreightPhotoPair('img12.png', 'img13.png'); ?>

</section>


<!-- =========================================
     FOOTER
========================================= -->

<?php include __DIR__ . '/includes/footer.php'; ?>

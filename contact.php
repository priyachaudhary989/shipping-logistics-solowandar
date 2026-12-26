
<?php
$pageTitle = 'Let’s Move Your Cargo Forward | Solowandar Shipping & Logistics';
$activePage = 'contact';

include __DIR__ . '/includes/header.php';
?>

<!-- =========================================
     CONTACT HERO SECTION
========================================= -->

<section class="page-hero">
    <div class="container">
        <div class="eyebrow dark"><span></span>SOLUTIONS THAT MOVE BUSINESS</div>

        <h1>Let’s Move Your Cargo Forward</h1>

        <p>
            Tell us what you need to move. Share your origin, destination, cargo type and preferred timeline and our team can follow up.
        </p>

        <div class="breadcrumbs">
            <a href="index.php">Home</a> / Contact
        </div>
    </div>
</section>


<!-- =========================================
     CONTACT INFORMATION AND ENQUIRY FORM
========================================= -->

<section class="section">

    <div class="container contact-layout">

        <!-- CONTACT DETAILS -->

        <div class="contact-copy">

            <div class="eyebrow dark">
                <span></span>
                GET IN TOUCH
            </div>

            <h2>Start a shipment conversation.</h2>

            <p>
                For a useful enquiry, include your cargo type,
                origin, destination, approximate weight or volume
                and expected shipping date.
            </p>


            <!-- OFFICE ADDRESS -->

            <div class="contact-card">

                <h3>Office Address</h3>

                <p>
                    Adinath Arcade, Shop No. 17, 2nd Floor,
                    #374, Mint Street, Near Hotel Mahashakti
                    International, Sowcarpet, Chennai – 600 079.
                </p>

            </div>


            <!-- DIRECTORS -->

            <div class="contact-card">

                <h3>Directors</h3>

                <p>
                    <b>Suraj Tiwari</b> ·
                    <a href="tel:+918000951125">
                        +91 80009 51125
                    </a>

                    <br>

                    <b>Deepak Mali</b> ·
                    <a href="tel:+919352039247">
                        +91 93520 39247
                    </a>
                </p>

            </div>


            <!-- EMAIL DETAILS -->

            <div class="contact-card">

                <h3>Email</h3>

                <p>
                    <a href="mailto:tiwarisuraj220494@gmail.com">
                        tiwarisuraj220494@gmail.com
                    </a>

                    <br>

                    <a href="mailto:deepakmali111199@gmail.com">
                        deepakmali111199@gmail.com
                    </a>
                </p>

            </div>

        </div>


        <!-- ENQUIRY FORM -->

        <form class="quote-form" id="quoteForm">

            <h3>Send an Enquiry</h3>

            <label>
                Your Name

                <input
                    type="text"
                    name="name"
                    required
                    placeholder="Full name">
            </label>


            <label>
                Email Address

                <input
                    type="email"
                    name="email"
                    required
                    placeholder="you@company.com">
            </label>


            <label>
                Phone Number

                <input
                    type="tel"
                    name="phone"
                    required
                    placeholder="Contact number">
            </label>


            <label>
                Service Required

                <select name="service">

                    <option>Air Freight</option>
                    <option>Sea Freight</option>
                    <option>Road Transport</option>
                    <option>Warehousing</option>
                    <option>Customs Clearance</option>
                    <option>General Enquiry</option>

                </select>

            </label>


            <label>
                Shipment Details

                <textarea
                    name="details"
                    rows="4"
                    placeholder="Origin, destination, cargo type, weight / volume..."></textarea>
            </label>


            <button class="btn btn-purple" type="submit">
                Prepare Email Enquiry ↗
            </button>

            <p class="form-note">
                This form opens your email application with the
                enquiry details. It does not submit data to a server.
            </p>

        </form>

    </div>





    <script>
document.getElementById("contactForm").addEventListener("submit", function(e) {
    e.preventDefault();

    const name = document.querySelector('[name="name"]').value;
    const email = document.querySelector('[name="email"]').value;
    const phone = document.querySelector('[name="phone"]').value;
    const subject = document.querySelector('[name="subject"]')?.value || "Website Enquiry";
    const message = document.querySelector('[name="message"]').value;

    const whatsappMessage = 
        `New Website Enquiry\n\n` +
        `Name: ${name}\n` +
        `Email: ${email}\n` +
        `Phone: ${phone}\n` +
        `Subject: ${subject}\n` +
        `Message: ${message}`;

    const encodedMessage = encodeURIComponent(whatsappMessage);

    const number1 = "918000951125";
    const number2 = "919352039247";

    window.open(`https://wa.me/${number1}?text=${encodedMessage}`, "_blank");
    window.open(`https://wa.me/${number2}?text=${encodedMessage}`, "_blank");
});
</script>

    <!-- =========================================
         GOOGLE MAP SECTION
    ========================================= -->

    <div class="container contact-map-section">

        <div class="contact-map-heading">

            <div class="eyebrow dark">
                <span></span>
                FIND OUR OFFICE
            </div>

            <h2>Visit Our Chennai Office</h2>

            <p>
                Visit us at Adinath Arcade, Shop No. 17,
                2nd Floor, #374, Mint Street, Near Hotel
                Mahashakti International, Sowcarpet,
                Chennai – 600 079.
            </p>

        </div>


        <!-- GOOGLE MAP -->

        <div class="contact-map">

            <iframe
                src="https://maps.google.com/maps?q=Adinath%20Arcade%2C%20Shop%20No.%2017%2C%202nd%20Floor%2C%20374%20Mint%20Street%2C%20Sowcarpet%2C%20Chennai%20600079&t=&z=16&ie=UTF8&iwloc=&output=embed"
                width="100%"
                height="450"
                style="border:0;"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="Solowandar Shipping and Logistics Chennai Office Map">
            </iframe>

        </div>


        <!-- DIRECTIONS LINK -->

        <a
            class="text-link map-direction-link"
            href="https://www.google.com/maps/search/?api=1&query=Adinath+Arcade%2C+374+Mint+Street%2C+Sowcarpet%2C+Chennai+600079"
            target="_blank"
            rel="noopener noreferrer">

            Get Directions <span>↗</span>

        </a>

    </div>


    <!-- =========================================
         CONTACT IMAGE SECTION
    ========================================= -->

    <div class="section-photo-pair reveal">

        <figure class="section-photo photo-main">

            <img
                loading="lazy"
                src="assets/images/img1.png"
                alt="Freight and logistics operations">

            <figcaption>
                Logistics in motion <span>01</span>
            </figcaption>

        </figure>


        <figure class="section-photo photo-side">

            <img
                loading="lazy"
                src="assets/images/img2.png"
                alt="Global cargo supply chain">

            <figcaption>
                Connected worldwide <span>02</span>
            </figcaption>

        </figure>

    </div>

</section>


<!-- =========================================
     CONTACT CTA SECTION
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
     SECTION 04 - TALK TO SOLOWANDAR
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

                <h2>Talk to Solowandar</h2>

            </div>

            <div>

                <p>
                    Tell us what you need to move and where
                    it needs to go.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>


    <div class="section-photo-pair reveal">

        <figure class="section-photo photo-main">

            <img
                loading="lazy"
                src="assets/images/img3.png"
                alt="Logistics and freight operations">

            <figcaption>
                Connected logistics <span>01</span>
            </figcaption>

        </figure>

        <figure class="section-photo photo-side">

            <img
                loading="lazy"
                src="assets/images/img4.png"
                alt="Cargo movement and supply chain">

            <figcaption>
                Moving business forward <span>02</span>
            </figcaption>

        </figure>

    </div>

</section>


<!-- =========================================
     SECTION 05 - REQUEST A QUOTATION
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

                <h2>Request a quotation</h2>

            </div>

            <div>

                <p>
                    Provide cargo details, origin, destination
                    and expected dispatch date.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>


    <div class="section-photo-pair reveal">

        <figure class="section-photo photo-main">

            <img
                loading="lazy"
                src="assets/images/img5.png"
                alt="Logistics and freight operations">

            <figcaption>
                Connected logistics <span>01</span>
            </figcaption>

        </figure>

        <figure class="section-photo photo-side">

            <img
                loading="lazy"
                src="assets/images/img6.png"
                alt="Cargo movement and supply chain">

            <figcaption>
                Moving business forward <span>02</span>
            </figcaption>

        </figure>

    </div>

</section>


<!-- =========================================
     SECTION 06 - GENERAL ENQUIRIES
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

                <h2>General enquiries</h2>

            </div>

            <div>

                <p>
                    Reach out for information about our company
                    and logistics services.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>


    <div class="section-photo-pair reveal">

        <figure class="section-photo photo-main">

            <img
                loading="lazy"
                src="assets/images/img7.png"
                alt="Logistics and freight operations">

            <figcaption>
                Connected logistics <span>01</span>
            </figcaption>

        </figure>

        <figure class="section-photo photo-side">

            <img
                loading="lazy"
                src="assets/images/img8.png"
                alt="Cargo movement and supply chain">

            <figcaption>
                Moving business forward <span>02</span>
            </figcaption>

        </figure>

    </div>

</section>


<!-- =========================================
     SECTION 07 - AIR FREIGHT ENQUIRIES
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

                <h2>Air freight enquiries</h2>

            </div>

            <div>

                <p>
                    Share shipment urgency, cargo weight,
                    dimensions and destination.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>


    <div class="section-photo-pair reveal">

        <figure class="section-photo photo-main">

            <img
                loading="lazy"
                src="assets/images/img9.png"
                alt="Logistics and freight operations">

            <figcaption>
                Connected logistics <span>01</span>
            </figcaption>

        </figure>

        <figure class="section-photo photo-side">

            <img
                loading="lazy"
                src="assets/images/img10.png"
                alt="Cargo movement and supply chain">

            <figcaption>
                Moving business forward <span>02</span>
            </figcaption>

        </figure>

    </div>

</section>


<!-- =========================================
     SECTION 08 - SEA FREIGHT ENQUIRIES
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

                <h2>Sea freight enquiries</h2>

            </div>

            <div>

                <p>
                    Share container type or cargo volume,
                    ports and preferred schedule.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>


    <div class="section-photo-pair reveal">

        <figure class="section-photo photo-main">

            <img
                loading="lazy"
                src="assets/images/img11.png"
                alt="Logistics and freight operations">

            <figcaption>
                Connected logistics <span>01</span>
            </figcaption>

        </figure>

        <figure class="section-photo photo-side">

            <img
                loading="lazy"
                src="assets/images/img12.png"
                alt="Cargo movement and supply chain">

            <figcaption>
                Moving business forward <span>02</span>
            </figcaption>

        </figure>

    </div>

</section>


<!-- =========================================
     SECTION 09 - ROAD TRANSPORT ENQUIRIES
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

                <h2>Road transport enquiries</h2>

            </div>

            <div>

                <p>
                    Provide pickup, delivery, cargo and
                    vehicle requirements.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>


    <div class="section-photo-pair reveal">

        <figure class="section-photo photo-main">

            <img
                loading="lazy"
                src="assets/images/img13.png"
                alt="Logistics and freight operations">

            <figcaption>
                Connected logistics <span>01</span>
            </figcaption>

        </figure>

        <figure class="section-photo photo-side">

            <img
                loading="lazy"
                src="assets/images/img14.png"
                alt="Cargo movement and supply chain">

            <figcaption>
                Moving business forward <span>02</span>
            </figcaption>

        </figure>

    </div>

</section>


<!-- =========================================
     SECTION 10 - WAREHOUSING ENQUIRIES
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

                <h2>Warehousing enquiries</h2>

            </div>

            <div>

                <p>
                    Tell us the location, volume, storage duration
                    and handling needs.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>


    <div class="section-photo-pair reveal">

        <figure class="section-photo photo-main">

            <img
                loading="lazy"
                src="assets/images/img15.webp"
                alt="Logistics and freight operations">

            <figcaption>
                Connected logistics <span>01</span>
            </figcaption>

        </figure>

        <figure class="section-photo photo-side">

            <img
                loading="lazy"
                src="assets/images/img1.png"
                alt="Cargo movement and supply chain">

            <figcaption>
                Moving business forward <span>02</span>
            </figcaption>

        </figure>

    </div>

</section>


<!-- =========================================
     SECTION 11 - CUSTOMS SUPPORT ENQUIRIES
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

                <h2>Customs support enquiries</h2>

            </div>

            <div>

                <p>
                    Share commodity details and shipment stage
                    for an initial discussion.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>


    <div class="section-photo-pair reveal">

        <figure class="section-photo photo-main">

            <img
                loading="lazy"
                src="assets/images/img2.png"
                alt="Logistics and freight operations">

            <figcaption>
                Connected logistics <span>01</span>
            </figcaption>

        </figure>

        <figure class="section-photo photo-side">

            <img
                loading="lazy"
                src="assets/images/img3.png"
                alt="Cargo movement and supply chain">

            <figcaption>
                Moving business forward <span>02</span>
            </figcaption>

        </figure>

    </div>

</section>


<!-- =========================================
     SECTION 12 - OUR CHENNAI OFFICE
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

                <h2>Our Chennai office</h2>

            </div>

            <div>

                <p>
                    Adinath Arcade, Shop No. 17, 2nd Floor,
                    Mint Street, near Hotel Mahashakti
                    International, Sowcarpet, Chennai – 600 079.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>


    <div class="section-photo-pair reveal">

        <figure class="section-photo photo-main">

            <img
                loading="lazy"
                src="assets/images/img4.png"
                alt="Logistics and freight operations">

            <figcaption>
                Connected logistics <span>01</span>
            </figcaption>

        </figure>

        <figure class="section-photo photo-side">

            <img
                loading="lazy"
                src="assets/images/img5.png"
                alt="Cargo movement and supply chain">

            <figcaption>
                Moving business forward <span>02</span>
            </figcaption>

        </figure>

    </div>

</section>


<!-- =========================================
     SECTION 13 - CALL OUR DIRECTORS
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

                <h2>Call our directors</h2>

            </div>

            <div>

                <p>
                    Suraj Tiwari: +91 80009 51125 |
                    Deepak Mali: +91 93520 39247.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>


    <div class="section-photo-pair reveal">

        <figure class="section-photo photo-main">

            <img
                loading="lazy"
                src="assets/images/img6.png"
                alt="Logistics and freight operations">

            <figcaption>
                Connected logistics <span>01</span>
            </figcaption>

        </figure>

        <figure class="section-photo photo-side">

            <img
                loading="lazy"
                src="assets/images/img7.png"
                alt="Cargo movement and supply chain">

            <figcaption>
                Moving business forward <span>02</span>
            </figcaption>

        </figure>

    </div>

</section>


<!-- =========================================
     SECTION 14 - EMAIL OUR TEAM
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

                <h2>Email our team</h2>

            </div>

            <div>

                <p>
                    Suraj Tiwari: tiwarisuraj220494@gmail.com |
                    Deepak Mali: deepakmali111199@gmail.com.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>


    <div class="section-photo-pair reveal">

        <figure class="section-photo photo-main">

            <img
                loading="lazy"
                src="assets/images/img8.png"
                alt="Logistics and freight operations">

            <figcaption>
                Connected logistics <span>01</span>
            </figcaption>

        </figure>

        <figure class="section-photo photo-side">

            <img
                loading="lazy"
                src="assets/images/img9.png"
                alt="Cargo movement and supply chain">

            <figcaption>
                Moving business forward <span>02</span>
            </figcaption>

        </figure>

    </div>

</section>


<!-- =========================================
     SECTION 15 - BUSINESS HOURS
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

                <h2>Business hours</h2>

            </div>

            <div>

                <p>
                    Please contact the team to confirm current
                    working hours and availability.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>


    <div class="section-photo-pair reveal">

        <figure class="section-photo photo-main">

            <img
                loading="lazy"
                src="assets/images/img10.png"
                alt="Logistics and freight operations">

            <figcaption>
                Connected logistics <span>01</span>
            </figcaption>

        </figure>

        <figure class="section-photo photo-side">

            <img
                loading="lazy"
                src="assets/images/img11.png"
                alt="Cargo movement and supply chain">

            <figcaption>
                Moving business forward <span>02</span>
            </figcaption>

        </figure>

    </div>

</section>


<!-- =========================================
     SECTION 16 - WHAT TO INCLUDE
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

                <h2>What to include</h2>

            </div>

            <div>

                <p>
                    Cargo description, quantity, weight,
                    dimensions, origin, destination and timeline.
                </p>

                <a class="text-link" href="contact.php">
                    Discuss your requirement <span>↗</span>
                </a>

            </div>

        </div>

    </div>


    <div class="section-photo-pair reveal">

        <figure class="section-photo photo-main">

            <img
                loading="lazy"
                src="assets/images/img12.png"
                alt="Logistics and freight operations">

            <figcaption>
                Connected logistics <span>01</span>
            </figcaption>

        </figure>

        <figure class="section-photo photo-side">

            <img
                loading="lazy"
                src="assets/images/img13.png"
                alt="Cargo movement and supply chain">

            <figcaption>
                Moving business forward <span>02</span>
            </figcaption>

        </figure>

    </div>

</section>


<!-- =========================================
     FOOTER
========================================= -->

<?php include __DIR__ . '/includes/footer.php'; ?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us | Elephant Developers</title>
    <?php include 'css.php'; ?>

    
</head>

<body>
    <?php include 'header.php'; ?>

    <!-- breadcrumb start -->
    <div class="breadcrumb-area-bg bg_image">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="bread-crumb-area-inner">
                        <div class="breadcrumb-top">
                            <a href="index.php">Home</a> /
                            <a class="active" href="contact.php">Contact Us</a>
                        </div>
                        <div class="bottom-title">
                            <h1 class="title">Contact Us</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- breadcrumb end -->

    

    <!-- image + form start -->
    <div class="rts-contact-area rts-section-gap">
        <div class="container">
            <div class="row align-items-center g-5">

                <div class="col-lg-6">
                    <div class="contct-thumbnail-left rts-reveal-one">
                        <img class="rts-reveal-image-one" src="assets/images/contact/01.jpg" alt="Contact Elephant Developers">
                    </div>

                    <ul class="ct-hours list-unstyled mt--40 mb-0">
                        <li><span>Monday &ndash; Saturday</span><strong>10:00 AM &ndash; 7:00 PM</strong></li>
                        <li><span>Sunday (Site Visits)</span><strong>By Appointment</strong></li>
                    </ul>
                </div>

                <div class="col-lg-6">
                    <div class="easy-appoinment-area">
                        <div class="title-left-style-seven-wrapper">
                            <span class="pre">Enquire Now</span>
                            <h2 class="title">Send Us a Message</h2>
                        </div>

                        <!-- ids below are used by assets/js/plugins/contact.form.js (AJAX submit) -->
                        <form id="contact-form" action="contact-submit.php" method="post">
                            <div class="row">
                                <div class="col-md-6">
                                    <input type="text" id="name" name="name" placeholder="Your Name" required>
                                </div>
                                <div class="col-md-6">
                                    <input type="tel" id="phone" name="phone" placeholder="Phone Number" required>
                                </div>
                            </div>
                            <input type="email" id="email" name="email" placeholder="Email Address" required>
                            <input type="text" id="subject" name="subject" placeholder="Interested In (e.g. Plot, Site Visit)">
                            <textarea id="message" name="message" placeholder="Your Message" required></textarea>

                            <button type="submit" class="rts-btn btn-primary">Send Message</button>
                            <div id="form-messages"></div>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- image + form end -->

    <!-- contact info start -->
    <div class="rts-section-gap ct-soft-bg">
        <div class="container">

            <div class="row justify-content-center text-center mb--50">
                <div class="col-lg-7">
                    <div class="title-style-center">
                        <div class="pre-title-area justify-content-center">
                            <span class="pre-title">Get In Touch</span>
                        </div>
                        <h2 class="title">Let's Talk About Your Dream Plot</h2>
                        <p class="disc mt--20">
                            Have a question about our projects, site visits or pricing?
                            Reach out to the Elephant Developers team &ndash; we reply within one working day.
                        </p>
                    </div>
                </div>
            </div>

            <div class="row g-4">

                <div class="col-lg-4 col-md-6">
                    <div class="ct-card">
                        <div class="contact-information">
                            <i class="fa-solid fa-phone"></i>
                            <div class="information">
                                <span>Call Us</span>
                                <a href="tel:+919999999999">+91 99999 99999</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-6">
                    <div class="ct-card">
                        <div class="contact-information">
                            <i class="fa-solid fa-envelope"></i>
                            <div class="information">
                                <span>Email Us</span>
                                <a href="mailto:info@elephantdevelopers.com">info@elephantdevelopers.com</a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-md-12">
                    <div class="ct-card">
                        <div class="contact-information">
                            <i class="fa-solid fa-location-dot"></i>
                            <div class="information">
                                <span>Visit Our Office</span>
                                <p>Your Office Address,<br>Pune, Maharashtra</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- contact info end -->

    <!-- map start -->
    <div class="container pb--50 pt--50">
        <div class="row">
            <div class="col-lg-12">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d8254.021045171208!2d-95.11818240981121!3d29.563301798292883!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sRestaurants!5e0!3m2!1sen!2sbd!4v1697535735266!5m2!1sen!2sbd"
                    width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </div>
    <!-- map end -->

    <?php include 'footer.php'; ?>

    <div id="anywhere-home"></div>

    <?php include 'js.php'; ?>
</body>

</html>
        <?php
        ob_start();
        include('php-mailer.php');
        ?>


        <!-- Page Wrapper End -->
        <div class="page-wrapper">

            <!-- Content Wrapper Start -->
            <div class="content-wrapper">
                <!-- Breadcrumb Start -->
                <div class="breadcrumb-wrap bg-f br-2">
                    <div class="container">
                        <div class="breadcrumb-title">
                            <h2>Contact Us</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="/">Home </a></li>
                                <li>Contact Us</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Breadcrumb End -->

                <!-- Contact Us section Start -->
                <section class="contact-us-wrap ptb-100">
                    <div class="container">
                        <div class="row gx-5">
                            <div class="col-xl-7 col-lg-7 col-12">
                                <div class="contact-form contactForm">
                                    <h3>Send Us A Message</h3>
                                    <form class="form-wrap" method="POST">
                                        <input type="hidden" name="form_type" value="contact">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input
                                                        type="text"
                                                        name="name"
                                                        placeholder="Name*"
                                                        value="<?= $name ?? '' ?>">
                                                    <span class="error-msg"><?= $nameErr ?? '' ?></span>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input
                                                        type="email"
                                                        name="email"
                                                        placeholder="Email*"
                                                        value="<?= $email ?? '' ?>">
                                                    <span class="error-msg"><?= $emailErr ?? '' ?></span>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input
                                                        type="text"
                                                        name="phone"
                                                        placeholder="Phone Number*"
                                                        value="<?= $phone ?? '' ?>">
                                                    <span class="error-msg"><?= $phoneErr ?? '' ?></span>
                                                </div>
                                            </div>

                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <input
                                                        type="text"
                                                        name="subject"
                                                        placeholder="Subject*"
                                                        value="<?= $subject ?? 'Appointment Booking' ?>">
                                                    <span class="error-msg"><?= $subjectErr ?? '' ?></span>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group v1">
                                                    <textarea
                                                        name="message"
                                                        placeholder="Your Messages.."
                                                        cols="30"
                                                        rows="10"><?= $message ?? '' ?></textarea>
                                                    <span class="error-msg"><?= $messageErr ?? '' ?></span>
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <button type="submit" class="btn style1">Send Message</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>
                            <div class="col-xl-5 col-lg-5 col-md-12">
                                <div class="row justify-content-center pb-75 mt-20">
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <div class="contact-item">
                                            <span class="contact-icon">
                                                <i class="flaticon-map"></i>
                                            </span>
                                            <div class="contact-info">
                                                <h3>Visit Us Anytime</h3>
                                                <p>BF Block , Aman Hospital Bf-6, Tagore Garden Landmark:, and, near Metro
                                                    Pillar 442, Delhi, 110027
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <div class="contact-item">
                                            <span class="contact-icon">
                                                <i class="flaticon-email-2"></i>
                                            </span>
                                            <div class="contact-info">
                                                <h3>Send An Email</h3>
                                                <a href="mailto:aman_hospital@yahoo.com"><span
                                                        class="__cf_email__">aman_hospital@yahoo.com</span></a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xl-12 col-lg-12 col-md-12">
                                        <div class="contact-item">
                                            <span class="contact-icon">
                                                <i class="flaticon-call"></i>
                                            </span>
                                            <div class="contact-info">
                                                <h3>Call Center</h3>
                                                <div class="d-flex">
                                                    <strong>Tel:&nbsp;</strong><br>
                                                    <a href="tel:25411114">011-25411114&nbsp; </a>,
                                                    <a href="tel:25166665">25166665&nbsp; </a>,
                                                    <a href="tel:47527408">47527408 &nbsp;</a>
                                                </div>
                                                <div class="d-flex">
                                                    <strong>Mobile:&nbsp;</strong><br>
                                                    <a href="tel:9990600091">+91-9990600091&nbsp; </a>,
                                                    <a href="tel:9871866817">9871866817</a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="comp-map">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3501.518926959902!2d77.11018387550119!3d28.644176975658382!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390d0589a15caf87%3A0x6393fedd6870ec4b!2sDr.%20Anshu%20Mathur%20Rana!5e0!3m2!1sen!2sin!4v1768997060307!5m2!1sen!2sin"></iframe>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Contact Us section End -->
            </div>
            <!-- Content wrapper end -->

        </div>
        <!-- Page Wrapper End -->


        <?php
        $content = ob_get_clean();
        require 'layout.php';
        ?>
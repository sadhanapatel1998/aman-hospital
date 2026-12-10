        <?php
        ob_start();
        ?>

        <!-- Page Wrapper Start -->
        <div class="page-wrapper">

            <!-- Content Wrapper Start -->
            <div class="content-wrapper">
                <!-- Breadcrumb Start -->
                <div class="breadcrumb-wrap bg-f br-2">
                    <div class="container">
                        <div class="breadcrumb-title">
                            <h2>Our Doctors</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="/">Home</a></li>
                                <li>Our Doctors</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Breadcrumb End -->

                <!-- Doctors Section Start -->
                <section class="ptb-80 bg-athens">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-8 offset-xl-2 col-lg-10 offset-lg-1 col-md-12" data-aos="fade-up" data-aos-duration="1200" data-aos-delay="100">
                                <div class="section-title style1 text-center mb-40">
                                    <span>Our Specialists</span>
                                    <h2>Meet Our Experienced Medical Team</h2>
                                </div>
                            </div>
                        </div>

                        <div class="row g-4 justify-content-center">
                            <!-- Doctor 1 -->
                            <div class="col-xl-4 col-lg-5 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="150">
                                <div class="ah-doc-page-card">
                                    <div class="ah-doc-top">
                                        <div class="ah-doc-circle-img">
                                            <img src="assets/img/doctors/dr-anshu-mathur.jpg" alt="Dr. Anshu Mathur - Gynecology &amp; Obstetrics Specialist">
                                        </div>
                                        <span class="ah-doc-dept-tag">Gynecology &amp; Obstetrics</span>
                                        <h3>Dr. Anshu Mathur</h3>
                                        <p class="ah-doc-subtitle">Senior Gynecologist &amp; Obstetrician</p>
                                    </div>
                                    <div class="ah-doc-body">
                                        <p class="ah-doc-desc">
                                            Compassionate, evidence-based care for women’s health, maternity, and minimally invasive gynecological procedures.
                                        </p>
                                        <ul class="content-feature-list list-style mb-3">
                                            <li><i class="ri-checkbox-circle-line"></i> Normal, Painless &amp; Cesarean Deliveries</li>
                                            <li><i class="ri-checkbox-circle-line"></i> High-Risk Pregnancy Management</li>
                                            <li><i class="ri-checkbox-circle-line"></i> PCOS, Fibroids &amp; Hormonal Care</li>
                                        </ul>
                                        <div class="ah-doc-actions">
                                            <a href="contact-us.php" class="btn style1">Book Appointment</a>
                                            <a href="tel:9990600091" class="ah-doc-call-link"><i class="ri-phone-fill"></i> +91-9990600091</a>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Doctor 2 -->
                            <div class="col-xl-4 col-lg-5 col-md-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="250">
                                <div class="ah-doc-page-card">
                                    <div class="ah-doc-top">
                                        <div class="ah-doc-circle-img">
                                            <img src="assets/img/doctors/dr-lakshay-rana.jpg" alt="Dr. Lakshay Rana - Laparoscopic &amp; General Surgeon">
                                        </div>
                                        <span class="ah-doc-dept-tag">Laparoscopic &amp; General Surgery</span>
                                        <h3>Dr. Lakshay Rana</h3>
                                        <p class="ah-doc-subtitle">Senior Laparoscopic &amp; Laser Surgeon</p>
                                    </div>
                                    <div class="ah-doc-body">
                                        <p class="ah-doc-desc">
                                            Specializes in minimally invasive keyhole surgeries and laser proctology for faster healing and minimal discomfort.
                                        </p>
                                        <ul class="content-feature-list list-style mb-3">
                                            <li><i class="ri-checkbox-circle-line"></i> Laparoscopic (Keyhole) Surgery</li>
                                            <li><i class="ri-checkbox-circle-line"></i> Gallbladder Stones &amp; Hernia Repair</li>
                                            <li><i class="ri-checkbox-circle-line"></i> Painless Laser Treatment for Piles</li>
                                        </ul>
                                        <div class="ah-doc-actions">
                                            <a href="contact-us.php" class="btn style1">Book Appointment</a>
                                            <a href="tel:9990600091" class="ah-doc-call-link"><i class="ri-phone-fill"></i> +91-9990600091</a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- Doctors Section End -->
            </div>
            <!-- Content wrapper end -->

        </div>
        <!-- Page Wrapper End -->

        <?php
        $content = ob_get_clean();
        require 'layout.php';
        ?>

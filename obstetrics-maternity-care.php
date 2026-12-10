        <?php
        ob_start();
        ?>


        <!-- Page Wrapper End -->
        <div class="page-wrapper">

            <!-- Content Wrapper Start -->
            <div class="content-wrapper">
                <!-- Breadcrumb Start -->
                <div class="breadcrumb-wrap bg-f br-2">
                    <div class="container">
                        <div class="breadcrumb-title">
                            <h2>Obstetrics & Maternity Care</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="/">Home </a></li>
                                <li>Obstetrics & Maternity Care</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Breadcrumb End -->

                <!-- Blog Details Section Start -->
                <section class="service-details-section">
                    <div class="blog-details-wrap ptb-100 ">
                        <div class="container">
                            <div class="row gx-5">
                                <div class="col-xl-4 col-lg-12 order-xl-1 order-lg-2 order-md-2 order-2">
                                    <?php include('include/services-sidebar.php') ?>
                                </div>
                                <div class="col-xl-8 col-lg-12 order-xl-2 order-lg-1 order-md-1 order-1">
                                    <article>
                                        <h1>Obstetrics & Maternity Care</h1>

                                        <div class="post-para">
                                            <p>
                                                Obstetrics & Maternity Care focuses on providing complete medical support to women
                                                throughout pregnancy, childbirth, and the postnatal period. At Aman Hospital, we are
                                                committed to ensuring a safe, healthy, and comfortable journey for both mother and baby
                                                through every stage of pregnancy.
                                            </p>

                                            <p>
                                                Our experienced obstetricians offer personalized antenatal care, continuous monitoring,
                                                and compassionate guidance to manage both normal and high-risk pregnancies. We emphasize
                                                evidence-based care, early detection of complications, and emotional support for expecting mothers.
                                            </p>

                                            <div class="post-img">
                                                <img src="assets/img/services/obstetrics-maternity-care.jpg" alt="Obstetrics & Maternity Care">
                                            </div>

                                            <h3>Comprehensive Pregnancy & Delivery Services</h3>

                                            <p>
                                                Aman Hospital provides advanced maternity services including routine prenatal checkups,
                                                painless labor management, and safe delivery options. Our maternity team ensures
                                                round-the-clock care with modern facilities, emergency readiness, and neonatal support
                                                for the best possible outcomes.
                                            </p>

                                            <ul class="content-feature-list list-style mt-15">
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Comprehensive antenatal care with regular checkups and fetal monitoring
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Normal delivery, painless delivery, and Cesarean (C-section) delivery services
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Specialized care for high-risk pregnancies and pregnancy-related complications
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Advanced labor room facilities with 24/7 obstetric and emergency support
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Postnatal care, breastfeeding guidance, and newborn health support
                                                </li>
                                            </ul>

                                        </div>
                                    </article>
                                </div>


                            </div>
                        </div>
                    </div>
                </section>
                <!-- Blog Details Section End -->
            </div>
            <!-- Content wrapper end -->

        </div>
        <!-- Page Wrapper End -->


        <?php
        $content = ob_get_clean();
        require 'layout.php';
        ?>
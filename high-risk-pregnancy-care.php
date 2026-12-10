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
                            <h2>High-Risk Pregnancy Care</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="/">Home </a></li>
                                <li>High-Risk Pregnancy Care</li>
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
                                        <h1>High-Risk Pregnancy Care</h1>

                                        <div class="post-para">
                                            <p>
                                                High-risk pregnancy requires specialized medical attention to ensure the safety and
                                                well-being of both mother and baby. At Aman Hospital, we provide comprehensive care for
                                                high-risk pregnancies with advanced monitoring, expert medical supervision, and
                                                personalized treatment plans throughout the pregnancy journey.
                                            </p>

                                            <p>
                                                Our experienced obstetricians carefully manage conditions such as gestational diabetes,
                                                high blood pressure, multiple pregnancies, previous pregnancy complications, and other
                                                medical concerns. We focus on early detection, continuous monitoring, and timely
                                                intervention to reduce risks and promote healthy outcomes.
                                            </p>

                                            <div class="post-img">
                                                <img src="assets/img/services/high-risk-pregnancy-care.jpg" alt="High-Risk Pregnancy Care">
                                            </div>

                                            <h3>Specialized Monitoring & Advanced Maternity Support</h3>

                                            <p>
                                                Aman Hospital is equipped with modern diagnostic tools, fetal monitoring systems, and
                                                emergency facilities to manage complex pregnancies. Our multidisciplinary team works
                                                closely with expectant mothers, providing emotional support and round-the-clock care
                                                for a safe and confident pregnancy experience.
                                            </p>

                                            <ul class="content-feature-list list-style mt-15">
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Specialized antenatal care and frequent monitoring for high-risk pregnancies
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Management of gestational diabetes, hypertension, and pregnancy-related complications
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Advanced fetal surveillance and diagnostic imaging services
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Access to emergency obstetric care and neonatal support units
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Personalized counseling, nutritional guidance, and post-delivery follow-up care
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
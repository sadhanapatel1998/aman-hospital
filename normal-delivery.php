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
                            <h2>Normal Delivery</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="/">Home </a></li>
                                <li>Normal Delivery</li>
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
                                        <h1>Safe & Comfortable Normal Delivery Care</h1>

                                        <div class="post-para">
                                            <p>
                                                Normal delivery is a natural and healthy way of childbirth that promotes quicker recovery
                                                for the mother and early bonding with the newborn. At Aman Hospital, we focus on providing
                                                safe, supportive, and well-monitored normal delivery services to ensure the well-being of
                                                both mother and baby.
                                            </p>

                                            <p>
                                                Our experienced obstetric team closely monitors every stage of labor, offering emotional
                                                support, pain management guidance, and continuous medical supervision. We follow
                                                evidence-based practices to encourage natural childbirth while prioritizing safety and comfort.
                                            </p>

                                            <div class="post-img">
                                                <img src="assets/img/services/normal-delivery.jpg" alt="Normal Delivery Care">
                                            </div>

                                            <h3>Comprehensive Care During Labor & Delivery</h3>

                                            <p>
                                                Aman Hospital provides advanced labor room facilities designed to support smooth and
                                                stress-free normal deliveries. Our team is equipped to handle both routine and emergency
                                                situations, ensuring timely intervention when required.
                                            </p>

                                            <ul class="content-feature-list list-style mt-15">
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Personalized antenatal planning to promote safe and natural childbirth
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Continuous monitoring of mother and baby throughout labor
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Pain management support and labor guidance by trained medical staff
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Well-equipped labor rooms with emergency backup facilities
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Post-delivery care, breastfeeding support, and newborn health monitoring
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
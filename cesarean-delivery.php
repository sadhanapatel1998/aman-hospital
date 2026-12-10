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
                            <h2>Cesarean Delivery (C-Section)</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="/">Home </a></li>
                                <li>Cesarean Delivery (C-Section)</li>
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
                                        <h1>Cesarean Delivery (C-Section)</h1>

                                        <div class="post-para">
                                            <p>
                                                Cesarean delivery, commonly known as C-Section, is a safe surgical procedure performed
                                                when normal delivery is not advisable for the health of the mother or baby. At Aman Hospital,
                                                we ensure that every C-Section is carefully planned and performed with the highest standards
                                                of medical safety and compassionate care.
                                            </p>

                                            <p>
                                                Our experienced obstetricians closely monitor pregnancy progress and recommend C-Section
                                                only when medically necessary. With advanced surgical techniques and anesthesia support,
                                                we focus on minimizing risks, reducing discomfort, and ensuring a smooth recovery for mothers.
                                            </p>

                                            <div class="post-img">
                                                <img src="assets/img/services/cesarean-delivery.jpg" alt="Cesarean Delivery (C-Section)">
                                            </div>

                                            <h3>Safe Surgical Delivery with Expert Care</h3>

                                            <p>
                                                Aman Hospital is equipped with modern operation theatres, emergency backup systems,
                                                and neonatal care units to provide safe Cesarean deliveries. Our multidisciplinary team
                                                ensures continuous monitoring before, during, and after surgery for the well-being of
                                                both mother and newborn.
                                            </p>

                                            <ul class="content-feature-list list-style mt-15">
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Planned and emergency Cesarean delivery services with expert surgical care
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Advanced anesthesia and pain management for a comfortable surgical experience
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Continuous monitoring of mother and baby during and after surgery
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Well-equipped operation theatres with 24/7 emergency support
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Postoperative care, recovery support, and newborn health monitoring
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
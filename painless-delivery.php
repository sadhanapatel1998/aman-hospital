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
                            <h2>Painless Delivery</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="/">Home </a></li>
                                <li>Painless Delivery</li>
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
                                        <h1>Painless Delivery</h1>

                                        <div class="post-para">
                                            <p>
                                                Painless delivery is a modern childbirth technique that helps reduce labor pain while
                                                ensuring the safety of both mother and baby. At Aman Hospital, we offer advanced painless
                                                delivery options to make the birthing experience more comfortable, calm, and stress-free
                                                for expecting mothers.
                                            </p>

                                            <p>
                                                Our experienced obstetricians and anesthetists work together to provide carefully monitored
                                                pain relief methods, such as epidural analgesia, while allowing natural labor to progress.
                                                Continuous monitoring ensures that both mother and baby remain safe throughout the process.
                                            </p>

                                            <div class="post-img">
                                                <img src="assets/img/services/painless-delivery.jpg" alt="Painless Delivery">
                                            </div>

                                            <h3>Safe & Comfortable Labor Experience</h3>

                                            <p>
                                                Aman Hospital’s maternity unit is equipped with modern labor rooms and emergency support
                                                systems to provide painless delivery with complete medical supervision. Our team focuses
                                                on minimizing discomfort while maintaining a smooth and natural delivery process whenever possible.
                                            </p>

                                            <ul class="content-feature-list list-style mt-15">
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Advanced pain management techniques including epidural anesthesia
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Continuous monitoring of mother and baby during labor
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Experienced obstetricians and anesthetists available round-the-clock
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Well-equipped labor rooms with emergency backup facilities
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Post-delivery care, breastfeeding support, and newborn monitoring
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
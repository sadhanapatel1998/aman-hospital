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
                            <h2>Treatment Piles</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="/">Home </a></li>
                                <li>Treatment Piles</li>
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
                                        <h1>Laser Treatment for Piles</h1>

                                        <div class="post-para">
                                            <p>
                                                Piles, also known as hemorrhoids, are swollen veins in the anal region that can cause pain,
                                                itching, bleeding, and discomfort during bowel movements. At Aman Hospital, we offer
                                                advanced laser treatment for piles to provide fast relief with minimal pain and downtime.
                                            </p>

                                            <p>
                                                Our experienced surgeons carefully assess the severity and type of piles to recommend the
                                                most effective treatment plan. Laser treatment is a minimally invasive procedure that
                                                targets the affected tissue precisely, reducing bleeding and promoting quicker healing.
                                            </p>

                                            <div class="post-img">
                                                <img src="assets/img/services/laser-treatment-for-piles.jpg" alt="Laser Treatment for Piles">
                                            </div>

                                            <h3>Safe, Painless & Minimally Invasive Piles Care</h3>

                                            <p>
                                                Aman Hospital specializes in laser piles treatment using modern technology and expert
                                                surgical care. The procedure is usually quick, causes minimal discomfort, and allows
                                                patients to return to normal activities sooner compared to conventional surgery.
                                            </p>

                                            <ul class="content-feature-list list-style mt-15">
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Advanced laser treatment for piles with minimal pain and bleeding
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    No stitches, minimal hospital stay, and faster recovery
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Precise and safe procedure performed by experienced surgeons
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Modern operation theatres with advanced laser technology
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Post-procedure care, dietary guidance, and lifestyle counseling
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
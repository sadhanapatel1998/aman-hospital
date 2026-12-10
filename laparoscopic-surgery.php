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
                            <h2>Laparoscopic Surgery</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="/">Home </a></li>
                                <li>Laparoscopic Surgery</li>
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
                                        <h1>Laparoscopic (Keyhole) Surgery</h1>

                                        <div class="post-para">
                                            <p>
                                                Laparoscopic surgery, also known as keyhole surgery, is a modern minimally invasive
                                                surgical technique that allows procedures to be performed through small incisions.
                                                At Aman Hospital, we offer advanced laparoscopic surgery for faster recovery, reduced
                                                pain, and minimal scarring.
                                            </p>

                                            <p>
                                                Our experienced surgeons use high-definition cameras and precision instruments to
                                                diagnose and treat various conditions with accuracy and safety. This approach helps
                                                reduce hospital stay, lower the risk of complications, and enable patients to return
                                                to their normal activities sooner.
                                            </p>

                                            <div class="post-img">
                                                <img src="assets/img/services/laparoscopic-surgery.jpg" alt="Laparoscopic Surgery">
                                            </div>

                                            <h3>Advanced Minimally Invasive Surgical Care</h3>

                                            <p>
                                                Aman Hospital is equipped with state-of-the-art operation theatres and advanced
                                                laparoscopic equipment to perform a wide range of surgical procedures. Our surgical
                                                team follows strict safety protocols and personalized care plans to ensure optimal
                                                outcomes for every patient.
                                            </p>

                                            <ul class="content-feature-list list-style mt-15">
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Minimally invasive laparoscopic procedures with smaller incisions and faster healing
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Reduced postoperative pain, minimal scarring, and shorter hospital stay
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Advanced diagnostic and therapeutic laparoscopic surgical techniques
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Well-equipped operation theatres with modern surgical and anesthesia support
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Comprehensive preoperative evaluation and postoperative care for safe recovery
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
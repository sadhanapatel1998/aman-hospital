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
                            <h2>Hernia Surgery</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="/">Home </a></li>
                                <li>Hernia Surgery</li>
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
                                        <h1>Hernia Surgery</h1>

                                        <div class="post-para">
                                            <p>
                                                A hernia occurs when an internal organ or tissue pushes through a weak area of muscle,
                                                causing pain, swelling, and discomfort. At Aman Hospital, we provide safe and effective
                                                hernia treatment using modern surgical techniques to relieve symptoms and prevent
                                                further complications.
                                            </p>

                                            <p>
                                                Our experienced surgeons carefully assess the type and severity of hernia to recommend
                                                the most suitable treatment approach. We offer both open and laparoscopic hernia surgery,
                                                ensuring personalized care and optimal outcomes for every patient.
                                            </p>

                                            <div class="post-img">
                                                <img src="assets/img/services/hernia-surgery.jpg" alt="Hernia Surgery">
                                            </div>

                                            <h3>Advanced & Minimally Invasive Hernia Repair</h3>

                                            <p>
                                                Aman Hospital specializes in minimally invasive laparoscopic hernia repair, which offers
                                                reduced pain, smaller incisions, and faster recovery compared to traditional surgery.
                                                Our surgical team follows strict safety standards and provides complete care before and
                                                after the procedure.
                                            </p>

                                            <ul class="content-feature-list list-style mt-15">
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Accurate diagnosis and evaluation of different types of hernia
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Laparoscopic and open hernia repair options based on patient needs
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Reduced postoperative pain, minimal scarring, and shorter hospital stay
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Modern operation theatres with advanced surgical and anesthesia support
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Comprehensive postoperative care and guidance for safe recovery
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
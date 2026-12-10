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
                            <h2>Gynecology Services</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="/">Home </a></li>
                                <li>Gynecology Services</li>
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
                                        <h1>Comprehensive Gynecology Care for Women’s Health</h1>

                                        <div class="post-para">
                                            <p>
                                                Gynecology focuses on the overall health and well-being of women at every stage of life.
                                                At Aman Hospital, we provide personalized gynecological care using modern medical
                                                technology and evidence-based practices to ensure accurate diagnosis and effective treatment.
                                            </p>

                                            <p>
                                                Our experienced gynecologists address a wide range of conditions including menstrual
                                                disorders, pelvic pain, infections, hormonal imbalances, and preventive health screenings.
                                                We emphasize compassionate care, patient education, and long-term health management.
                                            </p>

                                            <div class="post-img">
                                                <img src="assets/img/services/gynecology-services.jpg" alt="Gynecology Services">
                                            </div>

                                            <h3>Advanced Gynecological Treatments & Procedures</h3>

                                            <p>
                                                Aman Hospital offers advanced diagnostic and treatment options for gynecological conditions.
                                                From routine checkups to minimally invasive surgical procedures, our goal is to provide
                                                safe, effective, and comfortable care with faster recovery and minimal discomfort.
                                            </p>

                                            <ul class="content-feature-list list-style mt-15">
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Routine gynecological examinations, preventive screenings, and women’s health checkups
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Accurate diagnosis and advanced treatment of menstrual irregularities and hormonal disorders
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Comprehensive management of PCOS, uterine fibroids, ovarian cysts, and gynecological infections
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Minimally invasive, laparoscopic, and hysteroscopic gynecological procedures for faster recovery
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Personalized counseling, fertility guidance, and women’s wellness programs for long-term health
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
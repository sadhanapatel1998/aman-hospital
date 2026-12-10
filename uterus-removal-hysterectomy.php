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
                            <h2>Uterus Removal</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="/">Home </a></li>
                                <li>Uterus Removal (Hysterectomy)</li>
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
                                        <h1>Uterus Removal (Hysterectomy)</h1>

                                        <div class="post-para">
                                            <p>
                                                Uterus removal, medically known as hysterectomy, is a surgical procedure performed to
                                                treat various gynecological conditions such as fibroids, abnormal uterine bleeding,
                                                chronic pelvic pain, endometriosis, or uterine prolapse. At Aman Hospital, we provide
                                                safe and personalized hysterectomy care using advanced medical techniques.
                                            </p>

                                            <p>
                                                Our experienced gynecologists carefully evaluate each patient’s condition and recommend
                                                hysterectomy only when necessary. We focus on preserving overall health, minimizing
                                                discomfort, and ensuring a smooth recovery through comprehensive preoperative counseling
                                                and postoperative support.
                                            </p>

                                            <div class="post-img">
                                                <img src="assets/img/services/uterus-removal-hysterectomy.jpg" alt="Uterus Removal (Hysterectomy)">
                                            </div>

                                            <h3>Advanced & Minimally Invasive Hysterectomy Procedures</h3>

                                            <p>
                                                Aman Hospital offers minimally invasive hysterectomy options, including laparoscopic
                                                and vaginal approaches, which result in less pain, minimal scarring, and faster
                                                recovery compared to traditional surgery. Our surgical team follows strict safety
                                                protocols to ensure optimal outcomes for every patient.
                                            </p>

                                            <ul class="content-feature-list list-style mt-15">
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Thorough evaluation and counseling before recommending hysterectomy
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Laparoscopic and minimally invasive hysterectomy techniques
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Reduced postoperative pain, minimal scarring, and quicker recovery
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Modern operation theatres with experienced gynecologists and anesthesia support
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Comprehensive postoperative care and long-term women’s health guidance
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
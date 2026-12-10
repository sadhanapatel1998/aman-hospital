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
                            <h2>Gall Stones Treatment</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="/">Home </a></li>
                                <li>Gall Stones Treatment</li>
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
                                        <h1>Gall Stones Treatment</h1>

                                        <div class="post-para">
                                            <p>
                                                Gall stones are hardened deposits that form in the gallbladder and can cause abdominal pain,
                                                nausea, vomiting, and digestive discomfort. At Aman Hospital, we provide accurate diagnosis
                                                and effective treatment options for gall stones using advanced medical and surgical techniques.
                                            </p>

                                            <p>
                                                Our experienced surgeons carefully evaluate each patient’s condition to determine the most
                                                suitable treatment approach. Depending on the severity, treatment may include medication,
                                                lifestyle guidance, or minimally invasive surgical removal of the gallbladder to relieve
                                                symptoms and prevent complications.
                                            </p>

                                            <div class="post-img">
                                                <img src="assets/img/services/gall-stones-treatment.jpg" alt="Gall Stones Treatment">
                                            </div>

                                            <h3>Advanced & Minimally Invasive Gall Stone Care</h3>

                                            <p>
                                                Aman Hospital specializes in laparoscopic gall bladder surgery, a minimally invasive procedure
                                                that offers faster recovery, reduced pain, and minimal scarring. Our surgical team ensures
                                                safe treatment with comprehensive preoperative evaluation and attentive postoperative care.
                                            </p>

                                            <ul class="content-feature-list list-style mt-15">
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Accurate diagnosis of gall stones using modern imaging and diagnostic tools
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Laparoscopic gall bladder removal with minimal pain and faster recovery
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Experienced surgeons and advanced operation theatre facilities
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Comprehensive preoperative assessment and postoperative follow-up care
                                                </li>
                                                <li>
                                                    <i class="ri-checkbox-circle-line"></i>
                                                    Personalized dietary guidance and lifestyle counseling after treatment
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
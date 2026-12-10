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
                            <h2>Image Gallery</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="/">Home </a></li>
                                <li>Image Gallery</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Breadcrumb End -->

                <!-- Portfolio Section -->
                <section class="ah-portfolio-section portfolio-wrap ptb-100">
                    <div class="container">
                        <div class="row g-4">
                            <div class="col-xl-4 col-lg-6 col-md-6">
                                <div class="ah-portfolio-card">
                                    <a href="assets/img/portfolio/g1.jpg" data-fslightbox="aman-gallery">
                                        <img src="assets/img/portfolio/g1.jpg" alt="">
                                    </a>
                                </div>

                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-6">
                                <div class="ah-portfolio-card">
                                    <a href="assets/img/portfolio/g2.jpg" data-fslightbox="aman-gallery">
                                        <img src="assets/img/portfolio/g2.jpg" alt="">
                                    </a>
                                </div>

                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-6">
                                <div class="ah-portfolio-card">
                                    <a href="assets/img/portfolio/g3.jpg" data-fslightbox="aman-gallery">
                                        <img src="assets/img/portfolio/g3.jpg" alt="">
                                    </a>
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-6">
                                <div class="ah-portfolio-card">
                                    <a href="assets/img/portfolio/g4.jpg" data-fslightbox="aman-gallery">
                                        <img src="assets/img/portfolio/g4.jpg" alt="">
                                    </a>
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-6">
                                <div class="ah-portfolio-card">
                                    <a href="assets/img/portfolio/g5.jpg" data-fslightbox="aman-gallery">
                                        <img src="assets/img/portfolio/g5.jpg" alt="">
                                    </a>
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-6">
                                <div class="ah-portfolio-card">
                                    <a href="assets/img/portfolio/g6.jpg" data-fslightbox="aman-gallery">
                                        <img src="assets/img/portfolio/g6.jpg" alt="">
                                    </a>
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-6">
                                <div class="ah-portfolio-card">
                                    <a href="assets/img/portfolio/g10.jpg" data-fslightbox="aman-gallery">
                                        <img src="assets/img/portfolio/g10.jpg" alt="">
                                    </a>
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-6">
                                <div class="ah-portfolio-card">
                                    <a href="assets/img/portfolio/g8.jpg" data-fslightbox="aman-gallery">
                                        <img src="assets/img/portfolio/g8.jpg" alt="">
                                    </a>
                                </div>
                            </div>

                            <div class="col-xl-4 col-lg-6 col-md-6">
                                <div class="ah-portfolio-card">
                                    <a href="assets/img/portfolio/g9.jpg" data-fslightbox="aman-gallery">
                                        <img src="assets/img/portfolio/g9.jpg" alt="">
                                    </a>
                                </div>
                            </div>

                            <div class="col-xl-3 col-lg-6 col-md-6">
                                <div class="ah-portfolio-card">
                                    <a href="assets/img/portfolio/g11.jpg" data-fslightbox="aman-gallery">
                                        <img src="assets/img/portfolio/g11.jpg" alt="">
                                    </a>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-6 col-md-6">
                                <div class="ah-portfolio-card">
                                    <a href="assets/img/portfolio/g12.jpg" data-fslightbox="aman-gallery">
                                        <img src="assets/img/portfolio/g12.jpg" alt="">
                                    </a>
                                </div>
                            </div>
                            <div class="col-xl-3 col-lg-6 col-md-6">
                                <div class="ah-portfolio-card">
                                    <a href="assets/img/portfolio/g13.jpg" data-fslightbox="aman-gallery">
                                        <img src="assets/img/portfolio/g13.jpg" alt="">
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
            <!-- Content wrapper end -->

        </div>
        <!-- Page Wrapper End -->


        <?php
        $content = ob_get_clean();
        require 'layout.php';
        ?>
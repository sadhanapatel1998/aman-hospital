        <?php
        ob_start();
        include('include/services-data.php');
        ?>


        <!-- Page Wrapper End -->
        <div class="page-wrapper">

            <!-- Content Wrapper Start -->
            <div class="content-wrapper">
                <!-- Breadcrumb Start -->
                <div class="breadcrumb-wrap bg-f br-2">
                    <div class="container">
                        <div class="breadcrumb-title">
                            <h2>Our Services</h2>
                            <ul class="breadcrumb-menu list-style">
                                <li><a href="/">Home </a></li>
                                <li>Our Services</li>
                            </ul>
                        </div>
                    </div>
                </div>
                <!-- Breadcrumb End -->

                <!-- Service Section Start -->
                <section class="service-wrap style3 ptb-80 bg-athens">
                    <div class="container">
                        <div class="row">
                            <div class="col-xl-8 offset-xl-2 col-lg-10 offset-lg-1 col-md-12"
                                data-aos="fade-up" data-aos-duration="1200" data-aos-delay="200">
                                <div class="section-title style1 text-center mb-40">
                                    <span>Our Specialties</span>
                                    <h2>Multispeciality Treatments We Cover</h2>
                                </div>
                            </div>
                        </div>

                        <!-- Services Grid -->
                        <div class="row">

                            <?php
                            $delay = 200;
                            foreach ($services as $service):
                            ?>
                                <div class="col-xl-4 col-lg-6 col-md-6 mb-30"
                                    data-aos="fade-up"
                                    data-aos-duration="1200"
                                    data-aos-delay="<?php echo $delay; ?>">

                                    <div class="service-card style3 h-100">

                                        <div class="service-img">
                                            <img src="<?php echo $service['image']; ?>"
                                                alt="<?php echo $service['title']; ?>">
                                        </div>

                                        <div class="service-info">
                                            <h3>
                                                <a href="<?php echo $service['link']; ?>">
                                                    <?php echo $service['title']; ?>
                                                </a>
                                            </h3>

                                            <p>
                                                <?php echo $service['para']; ?>
                                            </p>

                                            <a href="<?php echo $service['link']; ?>" class="link style2">
                                                Read More
                                            </a>
                                        </div>

                                    </div>
                                </div>

                            <?php
                                $delay += 100;
                            endforeach;
                            ?>

                        </div>
                    </div>
                </section>
                <!-- Service Section End -->




            </div>
            <!-- Content wrapper end -->

        </div>
        <!-- Page Wrapper End -->


        <?php
        $content = ob_get_clean();
        require 'layout.php';
        ?>
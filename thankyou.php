        <?php
        ob_start();
        include('php-mailer.php');
        ?>


        <!-- Page Wrapper End -->
        <div class="page-wrapper">

            <!-- Content Wrapper Start -->
            <div class="content-wrapper">
                <!-- Error  Section start -->
                <div class="error-wrap ptb-100">
                    <div class="container">
                        <div class="row">
                            <div class="col-lg-8 offset-lg-2">
                                <div class="error-content">
                                    <img src="assets/img/thankyou.png" alt="Thank You Image">
                                    <p>
                                        Thank you for reaching out to Aman Hospital.
                                        We appreciate your trust in us and will respond to your enquiry as soon as possible.
                                    </p>
                                    <a href="/" class="btn style1">Return to Homepage</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Error  Section end -->

            </div>
            <!-- Content wrapper end -->

        </div>
        <!-- Page Wrapper End -->


        <?php
        $content = ob_get_clean();
        require 'layout.php';
        ?>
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
                                    <img src="assets/img/404.png" alt="Page Not Found">
                                    <h2>Oops! Page Not Found</h2>
                                    <p>
                                        The page you’re trying to reach isn’t available right now.
                                        It may have been moved, renamed, or is temporarily unavailable.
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
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Runner Gate</title>

    <!-- Bootstrap Core CSS -->
    <link href="<?= asset_url(); ?>css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="<?= asset_url(); ?>css/landing-page.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="<?= asset_url(); ?>font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Lato:300,400,700,300italic,400italic,700italic" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

    <?php
        if(isset($load_error)){ // If there is an error then run this
            unset($load_error); // unset $load_error
            //$load_error = null;
            echo "<script>window.onload=function(){location.href='#login'}</script>"; // JavaScript to take us back to the Login Form
        }
    ?>

</head>

<body>

    <!-- Navigation -->
    <nav class="navbar navbar-default navbar-fixed-top topnav" role="navigation">
        <div class="container topnav">
            <!-- Brand and toggle get grouped for better mobile display -->
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand topnav" href="#">Start Runner Gate</a>
            </div>
            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                <ul class="nav navbar-nav navbar-right">
                    <li>
                        <a href="#about">About</a>
                    </li>
                    <li>
                        <a href="#services">Services</a>
                    </li>
                    <li>
                        <a href="#login">Login</a>
                    </li>
                    <li>
                        <a href="#contact">Contact</a>
                    </li>
                </ul>
            </div>
            <!-- /.navbar-collapse -->
        </div>
        <!-- /.container -->
    </nav>


    <!-- Header -->
    <a name="about"></a>
    <div class="intro-header">
        <div class="container">

            <div class="row">
                <div class="col-lg-12">
                    <div class="intro-message">
                        <h1>Runner Gate</h1>
                        <hr class="intro-divider">
                        <h3>The Right Way To Run</h3>
                    </div>
                </div>
            </div>

        </div>
        <!-- /.container -->

    </div>
    <!-- /.intro-header -->

    <!-- Page Content -->

	<a  name="services"></a>
    <div class="content-section-a">

        <div class="container">
            <div class="row">
                <div class="col-lg-5 col-sm-6">
                    <hr class="section-heading-spacer">
                    <div class="clearfix"></div>
                    <h2 class="section-heading">Plan Marathons Quick & Easy</h2>
                    <p class="lead"> Aliquam in tellus quis magna gravida lacinia. Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis egestas.</p>
                </div>
                <div class="col-lg-5 col-lg-offset-2 col-sm-6">
                    <img class="img-responsive" src="<?= asset_url() ?>img/ipad.png" alt="">
                </div>
            </div>

        </div>
        <!-- /.container -->

    </div>
    <!-- /.content-section-a -->

    <div class="content-section-b">

        <div class="container">

            <div class="row">
                <div class="col-lg-5 col-lg-offset-1 col-sm-push-6  col-sm-6">
                    <hr class="section-heading-spacer">
                    <div class="clearfix"></div>
                    <h2 class="section-heading">Access To Great Equipment Prices</h2>
                    <p class="lead">Nam a eros id dolor tristique fringilla. Nullam id ligula quis mi ultricies tempus. Curabitur in mauris nisl. Morbi convallis, est vel faucibus vehicula, tortor velit sagittis sem, sed consequat nibh purus eget nulla. Cras ipsum leo, venenatis vel luctus ac, porttitor sed eros.</p>
                </div>
                <div class="col-lg-5 col-sm-pull-6  col-sm-6">
                    <img class="img-responsive" src="<?= asset_url() ?>img/dog.png" alt="">
                </div>
            </div>

        </div>
        <!-- /.container -->

    </div>
    <!-- /.content-section-b -->

    <div class="content-section-a">

        <div class="container">

            <div class="row">
                <div class="col-lg-5 col-sm-6">
                    <hr class="section-heading-spacer">
                    <div class="clearfix"></div>
                    <h2 class="section-heading">Connect With Other Runners</h2>
                    <p class="lead"> Ut iaculis arcu ante, ut condimentum felis pulvinar nec. Integer feugiat vel lectus sed varius. In eget nulla sit amet sapien fringilla pharetra. Mauris vehicula eros leo. Pellentesque tristique sollicitudin ipsum, vel euismod mauris bibendum id. Morbi a nisi accumsan, ullamcorper nisi et, facilisis arcu.</p>
                </div>
                <div class="col-lg-5 col-lg-offset-2 col-sm-6">
                    <img class="img-responsive" src="<?= asset_url() ?>img/phones.png" alt="">
                </div>
            </div>

        </div>
        <!-- /.container -->

        <a  name="login"></a>
        <div class="content-section-b">

            <div class="container">
                <div class="row">
                    <div class="col-sm-12">
                        <?= validation_errors('<p class="error">') ?>
                        <?php
                            if(isset($error_message)){
                                echo "<p class='error'>$error_message</p>";
                                $error_message = null;
                            }
                        ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-1 col-sm-1"></div>
                    <div class="col-lg-4 col-sm-4">
                        <h1>Login</h1>

                        <?php   // Look up CodeIgniter form builder documentation & form validation in the documentation website
                            echo form_open('home/login'); // action="home/login" - route
                            echo form_input('user_name', '', 'placeholder="username"')."<br/>"; // pass in 3 parameters
                            echo form_password('password', '', 'placeholder="password"')."<br/>"; // name="password", '', placeholder="password"
                            echo form_submit('submit', 'login'); // name="submit" value="login"
                            echo form_close(); // close the form with closing </form> tag
                        ?>
                    </div>

                    <div class="col-lg-5 col-lg-offset-2 col-sm-5">
                        <h1>Create Account</h1>

                        <?php   // Look up CodeIgniter form builder documentation
                        echo form_open('home/create'); // action="home/create" - route
                        echo form_input('name', '', 'placeholder="name"')."<br/>";
                        echo form_input('cuser_name', '', 'placeholder="username"')."<br/>"; // pass in 3 parameters
                        echo form_password('cpassword1', '', 'placeholder="password"')."<br/>"; // name="password", '',
                        echo form_password('cpassword2', '', 'placeholder="confirm password"')."<br/>";
                        echo form_submit('create', 'register'); // name="create" value="register"
                        echo form_close(); // close the form with closing </form> tag
                        ?>

                    </div>
                </div>

            </div>
            <!-- /.container -->

    </div>
    <!-- /.content-section-b -->

	<a  name="contact"></a>
    <div class="banner">

        <div class="container">

            <div class="row">
                <div class="col-lg-6">
                    <h2>Connect to Start Runner Gate:</h2>
                </div>
                <div class="col-lg-6">
                    <ul class="list-inline banner-social-buttons">
                        <li>
                            <a href="https://twitter.com/SBootstrap" class="btn btn-default btn-lg"><i class="fa fa-twitter fa-fw"></i> <span class="network-name">Twitter</span></a>
                        </li>
                        <li>
                            <a href="https://github.com/IronSummitMedia/startbootstrap" class="btn btn-default btn-lg"><i class="fa fa-github fa-fw"></i> <span class="network-name">Github</span></a>
                        </li>
                        <li>
                            <a href="#" class="btn btn-default btn-lg"><i class="fa fa-linkedin fa-fw"></i> <span class="network-name">Linkedin</span></a>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
        <!-- /.container -->

    </div>
    <!-- /.banner -->

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <ul class="list-inline">
                        <li>
                            <a href="#">Home</a>
                        </li>
                        <li class="footer-menu-divider">&sdot;</li>
                        <li>
                            <a href="#about">About</a>
                        </li>
                        <li class="footer-menu-divider">&sdot;</li>
                        <li>
                            <a href="#services">Services</a>
                        </li>
                        <li class="footer-menu-divider">&sdot;</li>
                        <li>
                            <a href="#contact">Contact</a>
                        </li>
                    </ul>
                    <p class="copyright text-muted small">Copyright &copy; Your Company 2014. All Rights Reserved</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- jQuery -->
    <script src="<?= asset_url() ?>js/jquery.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="<?= asset_url() ?>js/bootstrap.min.js"></script>

</body>

</html>

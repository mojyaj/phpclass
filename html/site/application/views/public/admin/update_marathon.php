
<?php
    print_r($race);
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin - Bootstrap Admin Template</title>

    <!-- Bootstrap Core CSS -->
    <link href="<?= asset_url(); ?>css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link href="<?= asset_url(); ?>css/sb-admin.css" rel="stylesheet">

    <!-- Custom Fonts -->
    <link href="<?= asset_url(); ?>font-awesome/css/font-awesome.min.css" rel="stylesheet" type="text/css">

    <!-- HTML5 Shim and Respond.js IE8 support of HTML5 elements and media queries -->
    <!-- WARNING: Respond.js doesn't work if you view the page via file:// -->
    <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body>

    <div id="wrapper">

        <!-- Navigation -->
        <!-- Navigation -->
        <nav class="navbar navbar-inverse navbar-fixed-top" role="navigation">
            <?php
            $this->load->view('includes/header');
            $this->load->view('includes/menu');
            ?>

        </nav>
            <!-- /.navbar-collapse -->
        </nav>

        <div id="page-wrapper">

            <div class="container-fluid">

                <!-- Page Heading -->
                <div class="row">
                    <div class="col-lg-12">
                        <h1 class="page-header">
                            Update Race
                        </h1>
                        <ol class="breadcrumb">
                            <li>
                                <i class="fa fa-dashboard"></i>  <a href="index.html">Dashboard</a>
                            </li>
                            <li class="active">
                                <i class="fa fa-edit"></i> Forms
                            </li>
                        </ol>
                    </div>
                </div>
                <!-- /.row -->

                <div class="row">

                    <h2>Add a New Race</h2>
                    <div class="col-lg-12">

                        <form action="/site/admin/update_race_post" method="POST" role="form">
                            <input type="hidden" name="txt_id" value="<?= $race[0]['race_id'] ?>" >
                            <div class="form-group">
                                <label for="name">Race Name</label>
                                <input type="text" name="txt_name" value="<?= $race[0]['race_name'] ?>" class="form-group">
                            </div>

                            <div class="form-group">
                                <label for="location">Race Location</label>
                                <input type="text"  name="txt_location" value="<?= $race[0]['race_location'] ?>" class="form-group">
                            </div>

                            <div class="form-group">
                                <label for="description">Race Description</label>
                                <textarea type="text"  name="txt_description" row="3" class="form-group"> <?= $race[0]['race_description'] ?> </textarea>
                            </div>

                            <div class="form-group">
                                <label for="datetime">Race Date & Time</label>
                                <input type="text" name="txt_date" value="<?= $race[0]['race_date_time'] ?>" class="form-group">
                            </div>

                            <button type="submit" class="btn btn-default">Update</button>

                        </form>

                    </div>
<!--                    <p><small>For complete documentation, please visit <a href="http://getbootstrap.com/css/#forms">Bootstrap's Form Documentation</small></small></a>.</p>-->

                    </div>
                </div>
                <!-- /.row -->

            </div>
            <!-- /.container-fluid -->

        </div>
        <!-- /#page-wrapper -->

    </div>
    <!-- /#wrapper -->

    <!-- jQuery -->
    <script src="<?= asset_url(); ?>js/jquery.js"></script>

    <!-- Bootstrap Core JavaScript -->
    <script src="<?= asset_url(); ?>js/bootstrap.min.js"></script>

</body>

</html>

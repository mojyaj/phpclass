<?php
include_once('../includes/dbconn.php');

$firstName = '';
$lastName = '';
$address;
$city;
$state;
$zip;
$phone;
$email;
$cpassword;
$memberkey;

if ( isset($_GET['id']) && !empty($_GET['id']) )
{
    try {
        $id = $_GET['id'];
        // var_dump($id); exit();

        $db = new PDO($dsn, $username, $password, $options);
        $sql = $db->prepare('
                       Select *
                       From phpclass.CUSTOMERS
                       Where CUSTOMERID = :ID  
                       ');
        $sql->bindValue(':ID', $id);
        $sql->execute();
        $row = $sql->fetch();
        // var_dump($row); exit();

        $firstName = $row['FIRSTNAME'];
        $lastName = $row['LASTNAME'];
        $address = $row['ADDRESS'];
        $city = $row['CITY'];
        $state = $row['STATE'];
        $zip = $row['ZIP'];
        $phone = $row['PHONE'];
        $email = $row['EMAIL'];
        $cpassword = $row['PASSWORD'];
        $memberkey = $row['MEMBERKEY'];

    } catch (PDOException $e) {
        $error = $e->getMessage();
        echo "Error: " . $error;
        exit();
    }

    // ensure that the id in the URL exist in the database, otherwise, redirect them to the login page
    if ($row == null)
    {
        header('Location:customerlogin.php');
    }

}
else {

}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customer Login</title>
    <link rel="stylesheet" type="text/css" href="../css/styles.css" />
    <link rel="stylesheet" type="text/css" href="../css/styles.css" />
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css"
          integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"
            integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"
            integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"
            integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>

    <style>
        h2 {
            text-align: center;
        }
        #state {
            margin-right: 114px;
        }

        #submit {
            padding: 1% 5% 1% 5%;
            marin-right: auto;
            align-items: center;
            font-size: .9em;
            float: left;
            position: relative;
            left: 10%;
        }

        #reset {
            padding: 1% 10% 1% 10%;
            maring-left: auto;
            align-items: center;
            font-size: .9em;
            float: right;
            position: relative;
            right: 10%;
        }

        .passerror {
            padding: 5px;
            text-align: center;
            background-color: orangered;
            font-weight: bolder;
        }

        .passsuccess {
            padding: 5px;
            text-align: center;
            background-color: lightgreen;
            font-weight: bolder;
        }
    </style>

</head>
<body>
<header>
    <?php include('../includes/header.php'); ?>

</header>

<nav>
    <?php include('../includes/nav.php'); ?>
</nav>

<main>
        <h2>Customer Page</h2> <br>
        <h3>Welcome <?php echo $firstName . " " . $lastName ?></h3>

        <p>Email: <?php echo $email ?> </p>
        <p>Address: <?php echo $address ?></p>
        <p>City: <?php echo $city ?></p>
        <p>State: <?php echo $state ?></p>
        <p>ZIP: <?php echo $zip ?></p>
        <p>Phone: <?php echo $phone ?> </p>
        <p>Password: <?php echo $cpassword ?></p>
        <p>Member Key: <?php echo $memberkey ?></p>

</main>

<footer>
    <?php include('../includes/footer.php'); ?>
</footer>

</body>
</html>

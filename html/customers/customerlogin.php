<?php
include_once('../includes/dbconn.php');
$email;
$cpassword;
$memberkey;
$subbmittedPassword;
$error;

if ( isset($_POST['email']) && !empty($_POST['email'])
    && isset($_POST['password']) && !empty($_POST['password']) )
    {
        $email = $_POST['email'];
        $submittedPassword = $_POST['password'];
//        var_dump($email, $cpassword);
        try { // SQL query only has EMAIL as a condition
            $db = new PDO($dsn, $username, $password, $options);
            $sql = $db->prepare("
                            Select CUSTOMERID, PASSWORD, MEMBERKEY 
                            From phpclass.CUSTOMERS
                            Where EMAIL = :email
                        ");
            $sql->bindValue(':email', $email);
            $sql->execute();
            $row = $sql->fetch();
            //var_dump($row); exit();

            $cpassword = $row['PASSWORD'];
            $memberkey = $row['MEMBERKEY'];

            if ($row != null){
               $hashedPassword = md5($submittedPassword . $memberkey);
               // var_dump($hashedPassword, $cpassword); exit();
               if ( $hashedPassword == $cpassword ) {
                   $redirect = 'Location:customerslogged.php?id=' . $row['CUSTOMERID'];
                   //var_dump($redirect); exit();
                   header($redirect);
               } else {
                   $error = 'User Does Not Exist';
               }
            }
            else {
                $error = 'User Does Not Exist';
            }
        }catch (PDOException $e) {
            $error = $e->getMessage();
            echo "Error: " . $error;
            exit();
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
    <h1>Customer Login</h1>

    <?php
    if( !empty($error) )
    {
        echo "<div class=\"alert alert-warning\" role=\"alert\">
                    User does not exist.
                    </div>";
    }
    ?>

    <form action="" method="POST">
        <table>
            <tr height="60">
                <th colspan="2">User Login</th>
            </tr>
            <tr>
                <th>Email</th>
                <td> <input type="email" id="email" name="email"  size="50" required /> </td>
            </tr>
            <tr>
                <th>Password</th>
                <td><input type="password" id="password" name="password"  size="50" required /></td>
            </tr>
            <tr>
                <td colspan="2">
                    <input name="userlogin" type="submit" value="Login" />
                </td>
            </tr>
        </table>
    </form>
    <br>

<!--  test if $row works  <p>--><?//= $row['CUSTOMERID'] ?><!--</p>-->

</main>

<footer>
    <?php include('../includes/footer.php'); ?>
</footer>

</body>
</html>

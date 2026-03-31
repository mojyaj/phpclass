<?php // REMINDER: Update Host Address


$fname;
$lname;
$phone;
$email;
$address;
$city;
$zip;
$state;
$confirmPassword = "";
$cid = "";
//$redirect = true;

//   Place Customer Information into form ---------------------------
//   password not included
include_once('../includes/dbconn.php');
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $cid = $_GET['id'];

    try {
        $db = new PDO($dsn, $username, $password, $options);
        $sql = $db->prepare("
                            SELECT * FROM phpclass.CUSTOMERS
                            WHERE customerid = :Cid;
                            ");
        $sql->bindValue(':Cid', $cid);
        $sql->execute();
        $row = $sql->fetch();

        $cid = $row['CUSTOMERID'];  // customer id
        $fname = $row['FIRSTNAME'];
        $lname = $row['LASTNAME'];
        $phone = $row['PHONE'];
        $email = $row['EMAIL'];
        $address = $row['ADDRESS'];
        $city = $row['CITY'];
        $zip = $row['ZIP'];
        $state = $row['STATE'];
        $custpassword = $row['PASSWORD'];
//      $redirect = true;
    } catch (PDOException $e) {
        echo "DB Error: " . $e->getMessage();
    }
}

//   Check Passwords ---------------------------------------------------
if (isset($_POST['password']) && isset($_POST['cpassword'])){
    if ($_POST['password'] != $_POST['cpassword']) {
        $confirmPassword = 0;
        $_POST['password'] = "";
        $_POST['cpassword'] = "";
    }
    else {
        $confirmPassword = 1;
    }
}

//   Update Customer --------------------------------------------------
if ($confirmPassword) {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $zip = $_POST['zip'];
    $state = $_POST['state'];
    $custpassword = $_POST['password'];
    // $cid already set

    try {
        $db = new PDO($dsn, $username, $password, $options);
        $sql = $db->prepare("
                                UPDATE phpclass.CUSTOMERS 
                                 SET FIRSTNAME = :Fname, LASTNAME = :Lname, ADDRESS = :Address, CITY = :City, STATE = :State, 
                                 ZIP = :Zip, PHONE = :Phone, EMAIL = :Email, 
                                     PASSWORD = :Password
                                WHERE CUSTOMERID = :Cid;
                                ");
        $sql->bindValue(':Fname', $fname);
        $sql->bindValue(':Lname', $lname);
        $sql->bindValue(':Address', $address);
        $sql->bindValue(':City', $city);
        $sql->bindValue(':State', $state);
        $sql->bindValue(':Zip', $zip);
        $sql->bindValue(':Phone', $phone);
        $sql->bindValue(':Email', $email);
        $sql->bindValue(':Password', $custpassword);
        $sql->bindValue(':Cid', $cid);
        $sql->execute();

        header("Location:customers.php?updatesuccess=1");
//        $redirect = true;
    } catch (PDOException $e) {
        echo "DB Error: " . $e->getMessage();
    }
} else {
    $confirmPassword = 0;
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assignment: Customer List Update</title>
    <!-- Different CSS file -->
    <link rel="stylesheet" type="text/css" href="custstyles/custstyles.css" />

    <!-- no bootstrap -->

    <style>
        h4 {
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

        #delete {
            padding: 1% 10% 1% 10%;
            font-size: .9em;
        }

        #btn {
            text-align: center;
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

    <script>

    </script>

</head>
<body>
<header>
    <?php include('../includes/header.php'); ?>
</header>
<nav>
    <?php include('../includes/nav.php'); ?>
</nav>

<main>
    <h2>Update Customers</h2>

        <h4>Make sure that both entries in the field 'password' match.</h4>

    <form action="" method="post">
        <!-- Customer ID -->
        <input type="hidden" name="customerid" value="<?= $cid ?>" />

        <!-- Personal Info -->
        <fieldset>
            <legend>Customer</legend>
            <p>
                <label for="fname">FirstName:</label>
                <input type="text" name="fname" id="fname" value="<?= $fname ?>" required>
            </p>
            <p>
                <label for="lname">LastName:</label>
                <input type="text" name="lname" id="lname" value="<?= $lname ?>" required>
            </p>
            <p>
                <label for="phone">Phone:</label>
                <input type="tel" name="phone" id="phone" pattern="[(][0-9]{3}[)][0-9]{3}-[0-9]{4}"
                       placeholder="(xxx)xxx-xxxx" value="<?= $phone ?>" required>
            </p>
            <p>
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" value="<?= $email ?>" required>
            </p>
        </fieldset>

        <!-- Address -->
        <fieldset>
            <legend>Address</legend>
            <p>
                <label for="address">Address:</label>
                <input type="text" name="address" id="address" value="<?= $address ?>" required>
            </p>
            <p>
                <label for="city">City:</label>
                <input type="text" name="city" id="city" value="<?= $city ?>" required>
            </p>
            <p>
                <label for="zip">Zip:</label>
                <input type="number" name="zip" id="zip" min="10000" max="99999" size="7"
                       placeholder="5 Digit ZIP Code" value="<?= $zip ?>" required>
            </p>
            <!-- State -->
            <p>
                <label for="state">State:</label>
                <select name="state" id="state" required>
                <option value=""></option>
                <option value="AL" <?php if($state == "AL") echo selected; ?>>AL</option>
                <option value="AK" <?php if($state == "AK") echo selected ?>>AK</option>
                <option value="AS" <?php if($state == "AS") echo selected ?>>AS</option>
                <option value="AD" <?php if($state == "AD") echo selected ?>>AD</option>
                <option value="AR" <?php if($state == "AR") echo selected ?>>AR</option>
                <option value="CA" <?php if($state == "CA") echo selected ?>>CA</option>
                <option value="DE" <?php if($state == "DE") echo selected ?>>DE</option>
                <option value="FL" <?php if($state == "FL") echo selected ?>>FL</option>
                <option value="GA" <?php if($state == "GA") echo selected ?>>GA</option>
                <option value="ID" <?php if($state == "ID") echo selected ?>>ID</option>
                <option value="IL" <?php if($state == "IL") echo selected ?>>IL</option>
                <option value="IN" <?php if($state == "IN") echo selected ?>>IN</option>
                <option value="KS" <?php if($state == "KS") echo selected ?>>KS</option>
                <option value="LA" <?php if($state == "LA") echo selected ?>>LA</option>
                <option value="MA" <?php if($state == "MA") echo selected ?>>MA</option>
                <option value="ME" <?php if($state == "ME") echo selected ?>>ME</option>
                <option value="MI" <?php if($state == "MI") echo selected ?>>MI</option>
                <option value="MN" <?php if($state == "MN") echo selected ?>>MN</option>
                <option value="MS" <?php if($state == "MS") echo selected ?>>MS</option>
                <option value="NV" <?php if($state == "NV") echo selected ?>>NV</option>
                <option value="NH" <?php if($state == "NH") echo selected ?>>NH</option>
                <option value="NY" <?php if($state == "NY") echo selected ?>>NY</option>
                <option value="OH" <?php if($state == "OH") echo selected ?>>OH</option>
                <option value="WA" <?php if($state == "WA") echo selected ?>>WA</option>
                <option value="WI" <?php if($state == "WI") echo selected ?>>WI</option>
                <option value="WY" <?php if($state == "WY") echo selected ?>>WY</option>
                </select>
            </p>
        </fieldset>

        <!-- Password -->
        <fieldset>
            <legend>Security</legend>
            <p>
                <label for="password">Password:</label>
                <input type="password" name="password" id="password"
                    <?php if(!$confirmPassword) echo autofocus; ?>
                       required>
            </p>
            <p>
                <label for="cpassword">Confirm Password:</label>
                <input type="password" name="cpassword" id="cpassword" placeholder="Re-enter Password" required>
            </p>
        </fieldset>

        <!-- Buttons -->
        <input type="submit" id="submit" value="Update Customer" />
         <input type="reset" id="reset" value="Reset" />
        <div id="btn"> <input type="button" id="delete" value="Delete" OnClick="
            deleteCustomer('<?= $fname ?>', '<?= $lname ?>','<?= $cid ?>')"/> </div>
    </form>

</main>

<footer>
    <script type="text/javascript">
        function deleteCustomer(fname, lname, id) {
            // confirm() alerts user for a 'OK' or 'Cancel' input.
            if (confirm(`Are you sure that you want to delete ${fname} ${lname}?`)) {
                // document.location.href used to connect to a specific file
                document.location.href = "customersdelete.php?id=" + id;
            }
        }
    </script>
    <?php include('../includes/footer.php'); ?>
</footer>

</body>
</html>


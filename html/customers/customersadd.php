<?php // REMINDER: Update Host Address

$fname = $_POST['fname'];
$lname = $_POST['lname'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$address = $_POST['address'];
$city = $_POST['city'];
$zip = $_POST['zip'];
$state = $_POST['state'];
$custpassword = $_POST['password'];
$memberykey = "";  // SALT
$redirect = false;
$salt = "";
$error_msg;

if ($_POST['password'] != $_POST['cpassword']) {
    $confirmPassword = 0;
    $error_msg = "Both password fields do not match";
    $_POST['password'] = "";
    $_POST['cpassword'] = "";
}
else {
    $confirmPassword = 1;
}

// Add New User into Database
include_once('../includes/dbconn.php');
if ($confirmPassword && isset($_POST['password'])) {

    try { // Run a query to retrun CustomerId that has the submitted password is already in the database
        $db = new PDO($dsn, $username, $password, $options);
        $sql = $db->prepare("
                    SELECT CUSTOMERID
                    FROM phpclass.CUSTOMERS
                    WHERE EMAIL = :Email
                    ");
        $sql->bindValue(':Email', $email);
        $sql->execute();
        $row = $sql->fetch();
        if($row != null){ // this part checks if a user with this email exists
            $error_msg = $email . " already exists as an account";
        } else { // If submitted email is not in the database, then run this block
            // Hash Password
            // GUID
            $salt = sprintf('%04X%04X%04X%04X%04X%04X%04X%04X', mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(16384, 20479), mt_rand(32768, 49151), mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(0, 65535));
            $memberkey = $salt;

            $sql = $db->prepare("
                                Insert Into phpclass.CUSTOMERS 
                                    (FIRSTNAME, LASTNAME, ADDRESS, CITY, STATE, ZIP, PHONE, EMAIL, PASSWORD, MEMBERKEY)
                                VALUES 
                                    (:fname, :lname, :address, :city, :state, :zip, :phone, :email, :password, :memberkey);
                            ");
            $sql->bindValue(':fname', $fname);
            $sql->bindValue(':lname', $lname);
            $sql->bindValue(':address', $address);
            $sql->bindValue(':city', $city);
            $sql->bindValue(':state', $state);
            $sql->bindValue(':zip', $zip);
            $sql->bindValue(':phone', $phone);
            $sql->bindValue(':email', $email);
            $sql->bindValue(':password', md5($custpassword . $memberkey));
            $sql->bindValue(':memberkey', $memberkey);
            $sql->execute();

            $redirect = true;
        }
    } catch (PDOException $e) {
        echo "DB Error: " . $e->getMessage();
    }

    if($redirect) { header("Location:customers.php?success=1"); }
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assignment: Customer List</title>
    <!-- Different CSS file -->
    <link rel="stylesheet" type="text/css" href="custstyles/custstyles.css" />

    <!-- no bootstrap -->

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
    <h2>Customers</h2>
    <!-- Input Error Notice for Password -->
    <div style="text-align: center;">
        <h4><strong>Make sure that both entries in the field 'password' match.</strong></h4>
        <?php if($error_msg) {
            echo $error_msg;
        } ?>
    </div>


    <form action="" method="post">
        <!-- Personal Info -->
        <fieldset>
            <legend>Customer</legend>
            <p>
                <label for="fname">FirstName:</label>
                <input type="text" name="fname" id="fname" value="" required>
            </p>
            <p>
                <label for="lname">LastName:</label>
                <input type="text" name="lname" id="lname" value="" required>
            </p>
            <p>
                <label for="phone">Phone:</label>
                <input type="tel" name="phone" id="phone" pattern="[(][0-9]{3}[)][0-9]{3}-[0-9]{4}"
                       placeholder="(xxx)xxx-xxxx" value="" required>
            </p>
            <p>
                <label for="email">Email:</label>
                <input type="email" name="email" id="email" value="" required>
            </p>
        </fieldset>

        <!-- Address -->
        <fieldset>
            <legend>Address</legend>
            <p>
                <label for="address">Address:</label>
                <input type="text" name="address" id="address" value="" required>
            </p>
            <p>
                <label for="city">City:</label>
                <input type="text" name="city" id="city" value="" required>
            </p>
            <p>
                <label for="zip">Zip:</label>
                <input type="number" name="zip" id="zip" min="10000" max="99999" size="7"
                       placeholder="5 Digit ZIP Code" value="" required>
            </p>
            <!-- State -->
            <p>
                <label for="state">State:</label>
                <select name="state" id="state" required>
                    <option value=""></option>
                    <option value="AL" >AL</option>
                    <option value="AK" >AK</option>
                    <option value="AS" >AS</option>
                    <option value="AD" >AD</option>
                    <option value="AR" >AR</option>
                    <option value="CA" >CA</option>
                    <option value="DE" >DE</option>
                    <option value="FL" >FL</option>
                    <option value="GA" >GA</option>
                    <option value="ID" >ID</option>
                    <option value="IL" >IL</option>
                    <option value="IN" >IN</option>
                    <option value="KS" >KS</option>
                    <option value="LA" >LA</option>
                    <option value="MA" >MA</option>
                    <option value="ME" >ME</option>
                    <option value="MI" >MI</option>
                    <option value="MN" >MN</option>
                    <option value="MS" >MS</option>
                    <option value="NV" >NV</option>
                    <option value="NH" >NH</option>
                    <option value="NY" >NY</option>
                    <option value="OH" >OH</option>
                    <option value="WA" >WA</option>
                    <option value="WI" >WI</option>
                    <option value="WY" >WY</option>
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
            </>
            <p>
                <label for="cpassword">Confirm Password:</label>
                <input type="password" name="cpassword" id="cpassword" placeholder="Re-enter Password" required>
            </p>
        </fieldset>

        <!-- Buttons -->
        <input type="submit" id="submit" value="Add Customer" />
        <input type="reset" id="reset" value="Reset" />
    </form>

</main>

<footer>
    <?php include('../includes/footer.php'); ?>
</footer>

</body>
</html>


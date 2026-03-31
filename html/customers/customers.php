
<?php // REMINDER: UPDATE HOST ADDRESS
include_once('../includes/dbconn.php');
try {
    $db = new PDO($dsn, $username, $password, $options);
    $sql = $db->prepare("
                            Select * from phpclass.CUSTOMERS;
                        ");
    $sql->execute();
    $row = $sql->fetchAll();

} catch (PDOException $e) {
    echo "DB Error: " . $e->getMessage();

}

// header("Location:customers.php?success=1");

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Assignment: Customer List</title>
    <link rel="stylesheet" type="text/css" href="../css/styles.css" />
    <link rel="stylesheet" type="text/css" href="custstyles/custstyles.css" />

<!--    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css"-->
<!--          integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">-->
<!--    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"-->
<!--            integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>-->
<!--    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"-->
<!--            integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>-->
<!--    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"-->
<!--            integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>-->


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

    <?php
    if(isset($_GET['success']))
    {
        echo "<div class=\"alert alert-success\" role=\"alert\">
                    Customer Added!
                    </div>";
    }
    ?>


    <table class="table table-bordered table-dark" width="100%";>
        <tr>
            <th>CustomerID</th>
            <th>FirstName</th>
            <th>LastName</th>
            <th class="paddUp">Address</th>
            <th>City</th>
            <th>State</th>
            <th>Zip</th>
            <th class="paddUp">Phone</th>
            <th>Email</th>
            <th>Password</th>
        </tr>
        <!-- Inserting database values -->
        <?php foreach($row as $cell): ?>
            <tr>
                <td> <?= $cell['CUSTOMERID'] ?> </td>
                <td> <a href="customersupdate.php?id=<?= $cell['CUSTOMERID'] ?>"> <?= $cell['FIRSTNAME'] ?> </td>
                <td> <?= $cell['LASTNAME'] ?> </td>
                <td> <?= $cell['ADDRESS'] ?> </td>
                <td> <?= $cell['CITY'] ?> </td>
                <td> <?= $cell['STATE'] ?> </td>
                <td> <?= $cell['ZIP'] ?> </td>
                <td> <?= $cell['PHONE'] ?> </td>
                <td> <?= $cell['EMAIL'] ?> </td>
                <td> <?= $cell['PASSWORD'] ?> </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <a href="customersadd.php" target="_self">Add Customer</a>

</main>

<footer>
    <?php include('../includes/footer.php'); ?>
</footer>

</body>
</html>


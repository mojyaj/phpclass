<?php
    // php.net/manual/en/pdo.construct.php for reference
    include_once('../includes/dbconn.php');
    try {
        $db = new PDO($dsn, $username, $password, $options);
        $sql = $db->prepare("SELECT * FROM phpclass.movielist");
        $sql->execute();
        $rows = $sql->fetchAll(); //print_r($row);
    }
    catch (PDOException $e) {
        $error = $e->getMessage();
        echo "Error: ".$error;
        exit();
    }

    echo '<br>';

    //print_r(PDO::getAvailableDrivers()); // prints database driver result: [0] => mysql
/**/
//try {
////  database already connected:  $db = new PDO($dsn, $username, $password, $options);
//    $sql = $db->prepare("SELECT * FROM phpclass.movielist");
//    $sql->execute();
//    $row = $sql->fetchAll(); //print_r($row);
//
//}
//catch (PDOException $e) {
//    $error = $e->getMessage();
//    echo "Error: ".$error;
//    exit();
//}
/**/
// $db = null; disconnect

//    $show = '';
//    if (isset($_POST['txt_search'])) {
//        $show = $_POST['txt_search'];                                    // or bindValue(':string', $string)
//                                     // unsafe to bind with single quotes. use bindParam(':string', $string)
//        $sql = $db->prepare("SELECT * FROM phpclass.deletethis WHERE id = :show;");
//        $sql->bindParam(':show', $show);
//        $sql->execute();
//        $row = $sql->fetchAll(); //print_r($row);
//    }
//    print_r($show);
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Movie List</title>
    <link rel="stylesheet" type="text/css" href="../css/styles.css" />

    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/css/bootstrap.min.css"
          integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous">
    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"
            integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"
            integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"
            integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script>

</head>

<body>
<header>
    <?php include('../includes/header.php'); ?>
</header>
<nav>
    <?php include('../includes/nav.php'); ?>
</nav>

<main>
    <h3>Movie List</h3>

    <?php
    if(isset($_GET['success']))
    {
        echo "<div class=\"alert alert-success\" role=\"alert\">
                    Movie Added!
                    </div>";
    }

    ?>

    <table border="1" width="80%" style="border-collapse: collapse; margin: 0 auto">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Rating</th>
        </tr>
        <?php foreach($rows as $row): ?>
            <tr>
                <td> <?= $row['id'] ?> </td>
                <td><a href="movieupdate.php?id=<?= $row['id'] ?>"><?= $row['name'] ?> </a>  </td>
                <td> <?= $row['rating'] ?> </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <p>
        <a href="movieadd.php" target="_self">Add a Movie</a>
    </p>


</main>

<footer>
    <?php include('../includes/footer.php'); ?>
</footer>

</body>
</html>

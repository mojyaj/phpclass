<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Loops & Strings</title>
    <link rel="stylesheet" type="text/css" href="../css/styles.css" />
</head>
<body>
<header>
    <?php include('../includes/header.php'); ?>

</header>

<nav>
    <?php include('../includes/nav.php'); ?>
</nav>

<main style="text-align: center;">
<?php
    $number = 100;  // comments
    //print($number."<br>");
    //echo($number."<br>");

//    echo "<h1>".$number."</h1>";
//    echo "<h1>$number</h1>";
//    echo "<h1>{$number}</h1>";
//    $result = "<h1>";
//    $result .= $number;
//    $result .= "</h1>";
//    echo $result;
//    echo '<h1>$number</h1>';

//    $num1 = 100;
//    $num2 = "50";
//    $num2 += $num2; echo "<h1>$num2</h1>"; echo $num2.$num2;
//    $result = $num1 + $num2;
//    echo "<h1>$result</h1>";
    $i = 1;
    while($i < 7) {
        echo "<h$i>While loop!</h$i>";
        $i++;
    }
    $j = 6;
    do {
        echo "<h$j>Do While loop!</h$j>";
        $j--;
    }while($j > 0);

    for ($t = 1; $t < 6; $t++){
        echo "<h$t>For loop!</h$t>";
    }

    echo "<br/><br/><hr/><br/>";
    $full_name = "Bobby Joe";
    echo "<h1>$full_name</h1>";

    echo "<br/><br/><hr/><br/>";
    // B o b b y   J o e
    // 0 1 2 3 4 5 6 7 8. Index
    $position = strpos($full_name, ' '); // search for space character.
    echo"<h1>$position</h1>";

    echo "<br/><br/><hr/><br/>";

    echo strtoupper($full_name);

    echo "<br/><br/><hr/><br/>";

    echo strtolower($full_name);

    echo "<br/><br/><hr/><br/>";

    $name_parts = explode(' ', $full_name); // explode into an array.
    echo "First Name: " . $name_parts[0];
    echo "<br>";
    echo "Last Name: " . $name_parts[1];

    echo "<br/><br/><hr/><br/>";
    $name_list = ['Mike', 'Bill', 'Susan'];
    $results = implode(' | ', $name_list); // Join array elements
    echo $results;                         // with a string

    echo "<br/><br/><br/><br/>";

    $string = ' testing ';
    echo trim($string);

    echo "<br/><br/><br/><br/>";



    echo "<br/><br/><br/><br/>";
?>
</main>

<footer>
    <?php include('../includes/footer.php'); ?>
</footer>

</body>
</html>


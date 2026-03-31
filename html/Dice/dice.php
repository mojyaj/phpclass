<?php
session_start();

    $yourScore = 0;
    $pcScore = 0;
    $userDice1 = 1;
    $userDice2 = 2;
    $pcDice1 = 1;
    $pcDice2 = 2;
    $pcDice3 = 3;
    $result = '';

    $userDice1 = mt_rand(1, 6);
    $userDice2 = mt_rand(1, 6);

    $pcDice1 = mt_rand(1,6);
    $pcDice2 = mt_rand(1,6);
    $pcDice3 = mt_rand(1,6);

    if (isset($_POST['hid']))   {

        $yourScore = $userDice1 + $userDice2;
        $pcScore = $pcDice1 + $pcDice2 + $pcDice3;

        if ($yourScore > $pcScore) $result = "Congratulations! You Win!";
        else if ($yourScore == $pcScore) $result = "Nobody wins. You still lose!";
        else $result = "Computer is the Winner! You lose!";
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dice Roller</title>
    <link rel="stylesheet" type="text/css" href="../css/styles.css" />
    <link rel="stylesheet" type="text/css" href="cssdice/styles.css" />
</head>
<body>
<header>
    <?php include('../includes/header.php'); ?>

</header>

<nav>
    <?php include('../includes/nav.php'); ?>
</nav>

<main>
    <h1>Dice Roller</h1>

    <h3>Your Score:  <?= $yourScore ?></h3>
    <div class="clearfix"  id="you">
        <img src="imgdice/dice_<?= $userDice1 ?>.png" alt="<?= $userDice1 ?>">
        <img src="imgdice/dice_<?= $userDice2 ?>.png" alt="<?= $userDice2 ?>">
    <br>
     </div>

    <h3>Computers Score: <?= $pcScore ?></h3>
    <div class="clearfix"  id="pc">
        <img src="imgdice/dice_<?= $pcDice1 ?>.png" alt="<?= $pcDice1 ?>">
        <img src="imgdice/dice_<?= $pcDice2 ?>.png" alt="<?= $pcDice2 ?>">
        <img src="imgdice/dice_<?= $pcDice3 ?>.png" alt="<?= $pcDice3 ?>">
    </div>
    <br>

    <h2>Result:   <?= $result ?> </h2>

    <form action="" method="POST">
        <label for="hid">Click the button to start</label><br>
        <input type="hidden" id="hid" name="hid" value="play">    <!-- Value of 'hidden' input element is set to "play" as the default.-->
        <input type="submit"  name="rolldice" value="Roll Dice">  <!-- Submit the value of 'hidden' input element.-->

    </form>

</main>

<footer>
    <?php include('../includes/footer.php'); ?>
</footer>

</body>
</html>


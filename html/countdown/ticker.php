<?php
// -- Defining some variables
    $SEC_PER_MIN = 60;
    $SEC_PER_HOUR = 60 * $SEC_PER_MIN; // 3600
    $SEC_PER_DAY = 24 * $SEC_PER_HOUR;
    $SEC_PER_YEAR = 365 * $SEC_PER_DAY;
//------------------------------------------------
    // Accounting for leap years.
    $year = date("Y");
    $currentday = date("Y/m/d");

    if($year % 4 == 0) // Check if the current year is divisible by 4. If so, then it is a leap year.
    {
        $SEC_PER_YEAR = 366 * $SEC_PER_DAY; // There are 366 days in a leap year.
    }
    // Also see line 33.
//------------------------------------------------
    $NOW = time();
    $NEXT_DECADE = mktime(0, 0, 0, 5, 17, 2021);

    // -- What's the difference in second between now and the next decade.
    $seconds = $NEXT_DECADE - $NOW;

    // -- calculating the number of years
    $years = floor($seconds / $SEC_PER_YEAR);
    // -- removing the number of year's worth of seconds from total
    $seconds = $seconds - ($SEC_PER_YEAR * $years);

    // -- calculating the number of days
    $days = floor($seconds / $SEC_PER_DAY);

 //--------------------------------------------------------------------------------
    if($year % 4 == 0) // Check if the current year is evenly divisible by 4. If so, then it is a leap year.
{
    // If the current date and count-down-to date is in between the leap day.
    if(($currentday <= "2020/29/2") && ($NEXT_DECADE > "2020/1/3"))
    {
        //Subtract one day because February 30th does not exist on a calender during a leap year.
        $days--;
    }
    }
//---------------------------------------------------------------------------------
    // -- removing the number of day's worth of seconds from total
    $seconds = $seconds - ($SEC_PER_DAY * $years);

    // -- calculating the number of hours
    $hours = floor($seconds / $SEC_PER_HOUR);
    // -- removing the number of hour's worth of seconds from total
    $seconds = $seconds - ($SEC_PER_HOUR * $years);

    // -- calculating the number of minutes
    $minutes = floor($seconds / $SEC_PER_MIN);
    // -- removing the number of minute's worth of seconds from total
    $seconds = $seconds - ($SEC_PER_HOUR * $years);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Countdown Demo</title>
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
    <h1>Countdown Demo</h1>
    <h2>Now: <?= $NOW ?></h2>
    <h3>Next Decade: <?= $NEXT_DECADE ?></h3>
    <h3>Total Diff: <?= $seconds ?></h3>
    <h3>Total Years: <?= $years ?></h3>
    <h3>Total Days: <?= $days ?></h3>
    <h3>Total Hours: <?= $hours ?></h3>
    <h3>Total Minutes: <?= $minutes ?></h3>
    <h3>Total Seconds: <?= $seconds ?></h3>
    <br>
    <h3>Current Day: <?= $currentday ?></h3>
    <h3>Last Day of the Semester: 2021/05/17</h3>

</main>

<footer>
    <?php include('../includes/footer.php'); ?>
</footer>

</body>
</html>


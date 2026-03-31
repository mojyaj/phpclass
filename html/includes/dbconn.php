<?php // UPDATE  HOST  ADDRESS  IN   $dsn
    $dsn = 'mysql:host=10.6.97.223;dbname=phpclass';
    $username = 'dbuser';
    $password = 'dbdev123';
    $options = [
        // $pdo->setAttribute(PDO::ATT_ERRMODE, PDO::ERRMODE_EXCEPTION);
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION ];

/**          alternative
    try {
    if PDO:
    $dsn = {database driver}:host={host address};dbname={data base name/schema};charset=utf-8;
    $pdo = new PDO($dsn, {user name}, {password});
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    return $pdo;
    }
    catch (PDOException $e) {
    echo "Connection failed: ".$e->getMessage();

    }

/**/

/**           Demo delete table
     <h3>Delete This Table</h3>
    <table border="1" width="80%" style="border-collapse: collapse;padding-top:100px; margin: 0 auto">
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Age</th>
        </tr>
        <tr>
            <td>test</td>
            <td>testname</td>
            <td>testage</td>
        </tr>

        <p> <?= $show ?> </p>

        <?php foreach($row as $rows): ?>
            <tr>
                <td> <?= $rows['id'] ?> </td>
                <td> <?= $rows['name'] ?> </td>
                <td> <?= $rows['age'] ?> </td>
            </tr>
        <?php endforeach; ?>
    </table>

    <form action="" method="POST" >
    <label for="txt_search">Search ID:</label>
    <input type="text" name="txt_search" id="txt_search" value="" />
    <button type="submit">Submit</button>
    </form>

/**/


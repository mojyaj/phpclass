<?php

include_once('../includes/dbconn.php');
if(isset($_GET['id']) && !empty($_GET['id']))
{
    $cid = $_GET['id'];

    try {
        $db = new PDO($dsn, $username, $password, $options);
        $sql = $db->prepare("
                        DELETE FROM 
                         phpclass.CUSTOMERS
                        WHERE
                         customerid = :Id;
                        ");
        $sql->bindValue(':Id', $cid);
        $sql->execute();
    }
    catch (PDOException $e) {
        $error = $e->getMessage();
        echo "Error: ".$error;
        exit();
    }
}
header("Location:customers.php?deletesuccess=1");


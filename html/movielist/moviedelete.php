<?php

include_once('../includes/dbconn.php');
if(isset($_GET['id']) && !empty($_GET['id']))
{
$id = $_GET['id'];
// print_r($id);exit; // test if $id has been retrieved

try {
    $db = new PDO($dsn, $username, $password, $options);
    $sql = $db->prepare("
                        DELETE fROM 
                         phpclass.movielist
                        WHERE
                         id = :Id;
                        ");
    $sql->bindValue(':Id', $id);
    $sql->execute();
    header("Location:movielist.php?success=1");
    }
    catch (PDOException $e) {
    $error = $e->getMessage();
    echo "Error: ".$error;
    exit();
    }
}
header("Location:movielist.php?");

?>
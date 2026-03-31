<?php
//-- require the Slim framework and autoload the framework
require "Slim/Slim.php";
\Slim\Slim::registerAutoloader();

/**
 * http method = Database Statement
 * put         = update
 * post        = insert
 * get         = select
 * delete      = delete
 */

//-- Instantiate the Slim framework class  ------------
$app = new \Slim\Slim();

    $app->get('/get-races', 'getRaces');                        // Get
    $app->get('/get-runner/:race_id', 'getRunner');           // Get
    $app->post('/add-runner', 'addRunner');          // Insert
    $app->delete('/delete-runner', 'deleteRunner');  // Delete
    $app->put('/update-runner', 'updateRunner');

    $app->run();

    function getRaces() {
        //echo "works";
        try {
            include_once('../../includes/dbconn.php');
            $db = new PDO($dsn, $username, $password, $options);
            $sql = $db->prepare("
                            SELECT
                            *
                            FROM
                            phpclass.race
                            ORDER BY race_id
                            ");
            $sql->execute();
            $rows = $sql->fetchAll(); //print_r($row);
            $result['races'] = $rows; // end-point

            echo json_encode($result); // Change format of $result into a 'json format'
        }
        catch (PDOException $e) {
            $error = $e->getMessage();
            $errors['error'] = $error;
            echo json_encode($errors); // send json error codes
            echo "Error: ".$error;
            exit();
        }
    }

    function getRunner($race_id) {
        // echo "race ID: $race_id";
        try {
            include_once('../../includes/dbconn.php');
            $db = new PDO($dsn, $username, $password, $options);
            $sql = $db->prepare("
                            SELECT
                                member_login.`name`,
                                member_login.email,
                                member_race.race_id
                            FROM member_login
                            INNER JOIN member_race
                            ON member_login.member_id = member_race.member_id
                            WHERE member_race.race_id = :RaceId
                            ");
            $sql->bindValue(':RaceId', $race_id);
            $sql->execute();
            $rows = $sql->fetchAll(); //print_r($row);
            $result['runners'] = $rows; // end-point

            echo json_encode($result);
        }
        catch (PDOException $e) {
            $error = $e->getMessage();
            $errors['error'] = $error;
            echo json_encode($errors); // send json error codes
            echo "Error: ".$error;
            exit();
        }
    }

    function addRunner() {
        $request = \Slim\Slim::getInstance()->request();
        $post_json = $request->getBody(); //{"member_id":"10","race_id":"1","member_key":"12345"}
        $post_data = json_decode($post_json, TRUE);
        $member_id = $post_data['member_id'];
        $race_id = $post_data['race_id'];
        $member_key = $post_data['member_key'];
        // echo "$member_id => $race_id => $member_key";

        //-- need to make sure the member key is valid (belongs to a promoter)
        include_once('../../includes/dbconn.php');
        try {
            $db = new PDO($dsn, $username, $password, $options);
            $sql = $db->prepare("
                            SELECT
                            race_id
                            FROM
                                member_race
                            INNER JOIN
                                member_login
                            ON
                                member_race.member_id = member_login.member_id
                            WHERE
                                member_login.member_key = :MemberKey AND
                                member_race.role_id = 3
                            ");
            $sql->bindValue(':MemberKey', $member_key);
            $sql->execute();
            $rows = $sql->fetch(); //print_r($row);

            if($rows != null) {
                echo "Good API key";
                $sql = $db->prepare("
                                INSERT INTO phpclass.member_race
                                (member_id, race_id, role_id)
                                VALUES (:MemberId, :RaceId, 1)
                                ");
                $sql->bindValue(':MemberId', $member_id);
                $sql->bindValue(':RaceId', $race_id);
                $sql->execute();
            } else {
                echo "Bad API key";
            }

            $result['runners'] = $rows; // end-point
            //echo json_encode();
        }
        catch (PDOException $e) {
            $error = $e->getMessage();
            $errors['error'] = $error;
            echo json_encode($errors); // send json error codes
            echo "Error: ".$error;
            exit();
        }
    }

    function deleteRunner(){
        $request = \Slim\Slim::getInstance()->request();
        $post_json = $request->getBody(); //{"member_id":"id","race_id":"id","member_key":"key"}
        $post_data = json_decode($post_json, TRUE);
        $member_id = $post_data['member_id'];
        $race_id = $post_data['race_id'];
        $member_key = $post_data['member_key'];
        // echo "$member_id => $race_id => $member_key";

        //-- need to make sure the member key is valid (belongs to a promoter)
        include_once('../../includes/dbconn.php');
        try {
            $db = new PDO($dsn, $username, $password, $options);
            $sql = $db->prepare("
                            SELECT
                                 race_id
                            FROM
                                member_race
                            INNER JOIN
                                member_login
                            ON
                                member_race.member_id = member_login.member_id
                            WHERE
                                member_login.member_key = :MemberKey AND
                                member_race.role_id = 3
                            ");
            $sql->bindValue(':MemberKey', $member_key);
            $sql->execute();
            $rows = $sql->fetch(); //print_r($row);

            if($rows != null) {
                echo "Good API key";
                // mySQL workbench syntax:
                $sql = $db->prepare("
                                DELETE FROM phpclass.member_race
                                WHERE member_id = :MemberId;
                                AND race_id = :RaceId;
                                ");
                $sql->bindValue(':MemberId', $member_id);
                $sql->bindValue(':RaceId', $race_id);
                $sql->execute();
            } else {
                echo "Bad API key";
            }

            $result['runners'] = $rows; // end-point
            //echo json_encode();
        }
        catch (PDOException $e) {
            $error = $e->getMessage();
            $errors['error'] = $error;
            echo json_encode($errors); // send json error codes
            echo "Error: ".$error;
            exit();
        }
    }

    function updateRunner() {
        $request = \Slim\Slim::getInstance()->request();
        $post_json = $request->getBody(); //{"member_id":"10","race_id":"1","member_key":"12345"}
        $post_data = json_decode($post_json, TRUE);
        $member_id = $post_data['member_id'];
        $race_id = $post_data['race_id'];
        $member_key = $post_data['member_key'];
        // echo "$member_id => $race_id => $member_key";

    }



/**
// Week 11 Assignment -------------------------------------
// routes
$app->get('/getRaces', 'getRaces');             // Get
$app->get('/getRunners/:raceId', 'getRunners'); // Get
$app->post('/addRunner/:runnerId', 'addRunner');          // Insert
$app->delete('/deleteRunner/:runnerId', 'deleteRunner');  // Delete
$app->put('/updateRunner', 'updateRunner');     // Update

$app->run();

// functions
function getRaces() {
    echo "Getting Races...";
}

function getRunners($raceId) {
    echo "Getting Runner " . $raceId . "...";
}

function addRunner($runnerId) {
    $request = \Slim\Slim::getInstance()->request();
    $post_json = $request->getBody(); //{"test":"test"}
    echo $post_json;
}

function deleteRunner($runnerId) {
    $request = \Slim\Slim::getInstance()->request();
    $post_json = $request->getBody();
    echo $post_json; // plain data result: {"fname":"Mong"}
}

function updateRunner() {
    $request = \Slim\Slim::getInstance()->request();
    $post_json = json_decode($request->getBody(), TRUE); // decode into an array[]
    echo $post_json['runnerId']; // decoded data result: Mong
}
// End of Week 11 Assignment ----------------------------------------------------------------------------------
/**/

/**
// Class Demo Code ---------------------------------------------------------------------------------------------
//-- Define/build routes. Can pass parameters to routes by adding '/:' to end of url route --------------------
//--  get/post/delete(CRUD)    ( '/url route' , 'function' )
$app->get('/getHello', 'getHello');
$app->get('/showMember/:memberName', 'showMember');
$app->post('/addMember/:memberName', 'addMember');
$app->post('/addJson', 'addJson');
$app->post('/getMemberAddress', 'getMemberAddress');
$app->post('/getMemberName', 'getMemberName');
$app->delete('/delMember/:userId', 'delMember');
//-- Run the app
$app->run();

//--  route functions  --
function getHello() {
        echo "Howdy World!";
}

function showMember($memberName) {
    echo "Hello $memberName";
}

function addMember($memberName) {
    echo "Adding Member $memberName";
}

function addJson() {
    $request = \Slim\Slim::getInstance()->request();
    // Decode a the $request so we can get an array[].
    $post_json = $request->getBody(); //{"test":"test")
    $post_data = json_decode($post_json, TRUE);
    // refactored version: $post_json = json_decode($request->getBody(), True);
    echo $post_data['address'];
}

function getMemberAddress() {
    $request = \Slim\Slim::getInstance()->request();
    $post_json = $request->getBody(); //{"test":"test")
    $post_data = json_decode($post_json, TRUE);
    echo $post_data['address'];
}

function getMemberName() {
    $request = \Slim\Slim::getInstance()->request();
    $post_json = $request->getBody(); //{"test":"test")
    $post_data = json_decode($post_json, TRUE);
    echo $post_data['fname'] . " " . $post_data['lname'];
}

function delMember($userId) {
    echo "deleting $userId";
}

/**/

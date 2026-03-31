<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Member extends CI_Model {

	public function user_login($email, $pwd){ // Takes in the input fields of email and password on the landing page
	    //return true;
        $this->load->database();
        $this->load->library('session');

        try {
            $db = new PDO($this->db->dsn, $this->db->username, $this->db->password, $this->db->options);
            $sql = $db->prepare("
                SELECT
                    password, member_key
                FROM phpclass.member_login
                WHERE email = :Email
                AND role_id = 3
                            ");
            $sql->bindValue(':Email', $email);
            $sql->execute();
            $row = $sql->fetch();
            //print_r($row);exit; // Test if $row is set

            if ($row != null) {
                $hashed_password = md5($pwd . $row['member_key']); // hashed password
                // var_dump($hashed_password, $row['password']); exit; // Check
                //-- password of given promoter check
                if ($hashed_password == $row['password']) {
                    //$_SESSION['UID'] = $row['member_key'];
                    $this->session->set_userdata(['UID' => $row['member_key']]); // Setting user data. set UID to member_key
                    return true;
                }  else {
                    return false;
                }
            } else {
                return false;
            }
        // End of Try
        }catch (PDOException $e) {
            // print_r($e);exit; // test
            // return false;
        }
    }

    public function user_create($name, $email, $pwd)
    {
        //var_dump($name, $email, $pwd); exit;
            $this->load->database();
            $this->load->library('session');

            try {
                // Check if the email already exists in our database
                $db = new PDO($this->db->dsn, $this->db->username, $this->db->password, $this->db->options);
                $sql = $db->prepare("
                    SELECT member_id 
                    FROM phpclass.member_login 
                    WHERE email = :Email
                    ");
                $sql->bindValue(':Email', $email);
                $sql->execute();
                $row = $sql->fetch();
                //var_dump($row);exit;

                if($row != null) { // If a row is returned from the database
                    // Tell the current user that this login account already exists
                    $data = ['load_error' => true,
                             'error_message'=>'This user already exists.'];
                    $this->load->view('public/home', $data);
                }
                else {
                    //var_dump($row);exit;
                    // Generate new Member Key
                    $member_key = sprintf('%04X%04X%04X%04X%04X%04X%04X%04X', mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(16384, 20479), mt_rand(32768, 49151), mt_rand(0, 65535), mt_rand(0, 65535), mt_rand(0, 65535));

                    // Do db stuff
                    $sql = $db->prepare("
                    Insert Into
                        phpclass.member_login (name, email, password, role_id, member_key)
                    Values
                        (:Name, :Email, :Password, 3, :MemberKey)
                                ");
                    $sql->bindValue(':Name', $name);
                    $sql->bindValue(':Email', $email);
                    $sql->bindValue(':Password', md5($pwd.$member_key));
                    $sql->bindValue(':MemberKey', $member_key);
                    $sql->execute();

                    $data = ['load_error' => true,
                        'error_message'=>'New User Login Created.'];
                    $this->load->view('public/home', $data);
                }

            // End of Try
            }catch (PDOException $e) {
                // print_r($e);exit; // test
                // return false;
            }
    }
}

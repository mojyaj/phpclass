<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Race extends CI_Model {

    /**
     * Get races from phpclass.race table
     *
     * @return mixed should be an array list of races
     */
	public function get_races()
    {
        $this->load->database();

        try { //-- ORM - Object Resource Manager. alternative to PDO object
            $query = $this->db->get("race"); //-- Select * From race
            return $query->result_array();
        //-- End of Try
        } catch (PDOException $e) {

        }
    }

    /**
     * Add a new race
     *
     * @param string $name race name
     * @param string $location race location
     * @param string $description race description
     * @param string $date race date Format: YYYY-MM-DD HH:MM:SS
     */
    public function add_race($name, $location, $description, $date)
    {
        $this->load->database();

        try {
            $data = [
                'race_name' => $name,
                'race_location' => $location,
                'race_description' => $description,
                'race_date_time' => $date
            ];
            //var_dump($data);exit;
            $query = $this->db->insert("race", $data); //-- Insert Into race
        //-- End of Try
        }catch (PDOException $e) {
            echo "DB Error: " . $e->getMessage();exit;
        }
    }

    /**
     * Delete the race
     *
     * @param int $id
     */
    public function delete_race($id)
    {
        $this->load->database();

        try {
            $data = [ 'race_id' => $id ];
            $query = $this->db->delete("race", $data); //-- Insert Into race
            //-- End of Try
        }catch (PDOException $e) {
            echo "DB Error: " . $e->getMessage();exit;
        }
    }

    public function get_race($id)
    {
        $this->load->database();

        try {
            $data = ['race_id' => $id];
            $query = $this->db->get_where("race", $data); // Get row Where primary key match
            return $query->result_array();
        //-- End of Try
        } catch (PDOException $e) {

        }
    }

    /**
     * Update a given race by race id
     *
     * @param string $name race name
     * @param string $location race location
     * @param string $description race description
     * @param string $date race date Format: YYYY-MM-DD HH:MM:SS
     * @param int $id phpclass.race primary key
     */
    public function update_race($name, $location, $description, $date, $id)
    {
        $this->load->database();

        try {
            $data = [
                'race_name' => $name,
                'race_location' => $location,
                'race_description' => $description,
                'race_date_time' => $date
            ];
            $this->db->where('race_id', $id); //-- Specify where() before calling update()
            $query = $this->db->update("race", $data); //-- Update race
            //-- End of Try
        }catch (PDOException $e) {
            echo "DB Error: " . $e->getMessage();exit;
        }
    }

}

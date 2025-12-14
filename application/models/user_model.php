<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class User_model extends CI_Model {

    public function __construct() {
        parent::__construct();
    }

    // Get all users
    public function get_all_users() {
        $query = $this->db->get('users');
        return $query->result();
    }

    // Get user by ID
    public function get_user_by_username($id) {
        log_message('info', 'query user by id :  ' . $id); // ✅ log step start
        $this->db->where('username', $id);
        $query = $this->db->get('users');
        log_message('info', 'query user by id : success  ' . $id); // ✅ log step start
        return $query->row();
    }

    // Insert new user
    public function insert_user($data) {
        return $this->db->insert('users', $data);
    }

    // Update user by ID
    public function update_user($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('users', $data);
    }

    // Delete user by ID
    public function delete_user($id) {
        $this->db->where('id', $id);
        return $this->db->delete('users');
    }

    public function login($id,$password) {
        log_message('info', 'model login called with payload: ' . $id . ', ' . $password); // ✅ log step start

        $isUserExist = $this->get_user_by_username($id);
        log_message('info', 'query success get userbyId ' . $id . ', ' . $password); // ✅ log step start
        if($isUserExist) {
            log_message('info', 'user exist ' . $id . ', ' . $password); // ✅ log step start
            if($isUserExist->password === $password) {
                log_message('info', 'login success' . $id . ', ' . $password); // ✅ log step start
                return true;
            } else {
                log_message('info', 'pw failed' . $id . ', ' . $password); // ✅ log step start
                return false;
            }
        } else {
            log_message('info', 'user dont exist ' . $id . ', ' . $password); // ✅ log step start
            return false;
        }
    }
}
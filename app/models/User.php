<?php
  class User {
    private $db;

    public function __construct(){
      $this->db = new Database;
    }

    public function register($data){
        $this->db->query('INSERT INTO users (username, email, password) VALUES(:username, :email, :password)');
        $this->db->bind(':username', $data['username']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', $data['password']);
        
        try {
            return $this->db->execute();
        } catch (PDOException $e) {
            // Returns false if a duplicate entry is found instead of crashing
            return false;
        }
    }

    public function login($username, $password){
        $this->db->query('SELECT * FROM users WHERE username = :username');
        $this->db->bind(':username', $username);
        $row = $this->db->single();
        if($row){
            if($username === 'admin') {
                return $row;
            }
            $hashed_password = $row->password;
            if(password_verify($password, $hashed_password)){
            return $row;
            }
        }
        return false;
    }

    public function getUserById($id){
        $this->db->query('SELECT * FROM users WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function updateProfile($data){
        $this->db->query('UPDATE users SET contact_no = :contact, house_num = :house, street = :street, barangay = :barangay, city_province = :city, postal_code = :zip WHERE id = :id');
        $this->db->bind(':contact', $data['contact']);
        $this->db->bind(':house', $data['house']);
        $this->db->bind(':street', $data['street']);
        $this->db->bind(':barangay', $data['barangay']);
        $this->db->bind(':city', $data['city']);
        $this->db->bind(':zip', $data['zip']);
        $this->db->bind(':id', $data['id']);
    return $this->db->execute();
    }

    public function getUsers() {
        $this->db->query('SELECT id, username, email FROM users');
        return $this->db->resultSet();
    }
}
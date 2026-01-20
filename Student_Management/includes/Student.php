<?php
// includes/Student.php - Student Model Class

class Student {
    private $conn;
    private $table = 'students';

    public $id;
    public $user_id;
    public $first_name;
    public $last_name;
    public $email;
    public $phone;
    public $date_of_birth;
    public $gender;
    public $address;
    public $city;
    public $state;
    public $zip_code;
    public $enrollment_date;
    public $status;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all students
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY first_name ASC";
        $result = $this->conn->query($query);
        return $result;
    }

    // Get single student by ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = " . intval($id);
        $result = $this->conn->query($query);
        return $result->fetch_assoc();
    }

    // Create new student
    public function create() {
        $query = "INSERT INTO " . $this->table . "
                SET first_name = '" . $this->conn->real_escape_string($this->first_name) . "',
                    last_name = '" . $this->conn->real_escape_string($this->last_name) . "',
                    email = '" . $this->conn->real_escape_string($this->email) . "',
                    phone = '" . $this->conn->real_escape_string($this->phone) . "',
                    date_of_birth = '" . $this->date_of_birth . "',
                    gender = '" . $this->conn->real_escape_string($this->gender) . "',
                    address = '" . $this->conn->real_escape_string($this->address) . "',
                    city = '" . $this->conn->real_escape_string($this->city) . "',
                    state = '" . $this->conn->real_escape_string($this->state) . "',
                    zip_code = '" . $this->conn->real_escape_string($this->zip_code) . "',
                    enrollment_date = '" . $this->enrollment_date . "',
                    status = '" . $this->conn->real_escape_string($this->status) . "'";

        return $this->conn->query($query);
    }

    // Update student
    public function update() {
        $query = "UPDATE " . $this->table . "
                SET first_name = '" . $this->conn->real_escape_string($this->first_name) . "',
                    last_name = '" . $this->conn->real_escape_string($this->last_name) . "',
                    email = '" . $this->conn->real_escape_string($this->email) . "',
                    phone = '" . $this->conn->real_escape_string($this->phone) . "',
                    date_of_birth = '" . $this->date_of_birth . "',
                    gender = '" . $this->conn->real_escape_string($this->gender) . "',
                    address = '" . $this->conn->real_escape_string($this->address) . "',
                    city = '" . $this->conn->real_escape_string($this->city) . "',
                    state = '" . $this->conn->real_escape_string($this->state) . "',
                    zip_code = '" . $this->conn->real_escape_string($this->zip_code) . "',
                    status = '" . $this->conn->real_escape_string($this->status) . "'
                WHERE id = " . intval($this->id);

        return $this->conn->query($query);
    }

    // Delete student
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = " . intval($id);
        return $this->conn->query($query);
    }

    // Search students
    public function search($keyword) {
        $keyword = $this->conn->real_escape_string($keyword);
        $query = "SELECT * FROM " . $this->table . "
                WHERE first_name LIKE '%$keyword%'
                OR last_name LIKE '%$keyword%'
                OR email LIKE '%$keyword%'
                ORDER BY first_name ASC";
        return $this->conn->query($query);
    }
}
?>

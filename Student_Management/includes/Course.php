<?php
// includes/Course.php - Course Model Class

class Course {
    private $conn;
    private $table = 'courses';

    public $id;
    public $course_code;
    public $course_name;
    public $description;
    public $credits;
    public $instructor;
    public $semester;
    public $capacity;
    public $enrolled_count;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Get all courses
    public function getAll() {
        $query = "SELECT * FROM " . $this->table . " ORDER BY course_code ASC";
        return $this->conn->query($query);
    }

    // Get single course by ID
    public function getById($id) {
        $query = "SELECT * FROM " . $this->table . " WHERE id = " . intval($id);
        $result = $this->conn->query($query);
        return $result->fetch_assoc();
    }

    // Create new course
    public function create() {
        $query = "INSERT INTO " . $this->table . "
                SET course_code = '" . $this->conn->real_escape_string($this->course_code) . "',
                    course_name = '" . $this->conn->real_escape_string($this->course_name) . "',
                    description = '" . $this->conn->real_escape_string($this->description) . "',
                    credits = " . intval($this->credits) . ",
                    instructor = '" . $this->conn->real_escape_string($this->instructor) . "',
                    semester = '" . $this->conn->real_escape_string($this->semester) . "',
                    capacity = " . intval($this->capacity);

        return $this->conn->query($query);
    }

    // Update course
    public function update() {
        $query = "UPDATE " . $this->table . "
                SET course_name = '" . $this->conn->real_escape_string($this->course_name) . "',
                    description = '" . $this->conn->real_escape_string($this->description) . "',
                    credits = " . intval($this->credits) . ",
                    instructor = '" . $this->conn->real_escape_string($this->instructor) . "',
                    semester = '" . $this->conn->real_escape_string($this->semester) . "',
                    capacity = " . intval($this->capacity) . "
                WHERE id = " . intval($this->id);

        return $this->conn->query($query);
    }

    // Delete course
    public function delete($id) {
        $query = "DELETE FROM " . $this->table . " WHERE id = " . intval($id);
        return $this->conn->query($query);
    }
}
?>

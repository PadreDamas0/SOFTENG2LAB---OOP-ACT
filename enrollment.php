<?php
class Student {
    private $name;
    private $courses = [];
    private $courseFee = 1450;

    public function __construct($name) {
    $this->name = $name;
    }

    public function addCourse($course) {
    $this->courses[] = $course;
    }

    public function removeCourse($course) {
        $key = array_search($course, $this->courses);
        if ($key !== false) {
            unset($this->courses[$key]);
        }
    }

    public function getTotalFee() {
     return count($this->courses) * $this->courseFee;
    }

    public function displayEnrollment() {
    echo "Student: {$this->name}<br>";
    echo "Enrolled Courses: " . implode(", ", $this->courses) . "<br>";
    echo "Total Fee: PHP " . $this->getTotalFee() . "<br>";
    }
}


$student = new Student("Juan Dela Cruz");
$student->addCourse("Math");
$student->addCourse("Science");
$student->addCourse("English");

$student->removeCourse("Science"); // deleting

$student->displayEnrollment();
?>

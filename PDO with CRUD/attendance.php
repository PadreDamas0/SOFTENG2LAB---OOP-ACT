<?php
require_once "dtabase.php";

class Attendance extends Database {
    protected $table = "attendance";

    public function addAttendance($student_id, $status) {
        return $this->create($this->table, ['student_id' => $student_id, 'status' => $status]);
    }

    public function getAttendance() {
        return $this->read($this->table);
    }

    public function updateAttendance($id, $status) {
        return $this->update($this->table, ['status' => $status], $id);
    }

    public function deleteAttendance($id) {
        return $this->delete($this->table, $id);
    }
}
?>

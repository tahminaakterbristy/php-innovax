<?php
class Student {
    private $file;
    private $students = [];

    public function __construct($file = __DIR__ . '/../data/students.json') {
        $this->file = $file;
        if (file_exists($this->file)) {
            $json = file_get_contents($this->file);
            $this->students = json_decode($json, true) ?? [];
        }
    }

    private function save() {
        file_put_contents($this->file, json_encode($this->students, JSON_PRETTY_PRINT));
    }

    public function getAll() {
        return $this->students;
    }

    public function getById($id) {
        foreach ($this->students as $student) {
            if ($student['id'] == $id) {
                return $student;
            }
        }
        return null;
    }

    public function add($data) {
        $data['id'] = uniqid(); 
        $this->students[] = $data;
        $this->save();
    }

    public function update($id, $data) {
        foreach ($this->students as &$student) {
            if ($student['id'] == $id) {
                $student = array_merge($student, $data);
                $this->save();
                return true;
            }
        }
        return false;
    }

    public function delete($id) {
        foreach ($this->students as $index => $student) {
            if ($student['id'] == $id) {
                array_splice($this->students, $index, 1);
                $this->save();
                return true;
            }
        }
        return false;
    }
}

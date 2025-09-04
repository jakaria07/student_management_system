<?php
require_once 'FileManager.php';

class Student {
    private $fileManager;
    private $studentsFile = 'data/students.json';
    
    public function __construct() {
        $this->fileManager = new FileManager();
    }
    
    public function add($name, $age, $email, $course) {
        $students = $this->fileManager->readJson($this->studentsFile);
        $id = count($students) + 1;
        $students[] = [
            'id' => $id,
            'name' => $name,
            'age' => (int)$age,
            'email' => $email,
            'course' => $course
        ];
        return $this->fileManager->writeJson($this->studentsFile, $students);
    }
    
    public function edit($id, $name, $age, $email, $course) {
        $students = $this->fileManager->readJson($this->studentsFile);
        foreach ($students as &$student) {
            if ($student['id'] == $id) {
                $student['name'] = $name;
                $student['age'] = (int)$age;
                $student['email'] = $email;
                $student['course'] = $course;
                return $this->fileManager->writeJson($this->studentsFile, $students);
            }
        }
        return false;
    }
    
    public function delete($id) {
        $students = $this->fileManager->readJson($this->studentsFile);
        $newStudents = array_filter($students, function($student) use ($id) {
            return $student['id'] != $id;
        });
        $newStudents = array_values($newStudents);
        return $this->fileManager->writeJson($this->studentsFile, $newStudents);
    }
    
    public function getAll() {
        return $this->fileManager->readJson($this->studentsFile);
    }
}
?>
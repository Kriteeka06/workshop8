<?php

require_once __DIR__ . '/../models/Student.php';

class StudentController
{
    private $student;
    private $blade;

    public function __construct($db, $blade)
    {
        $this->student = new Student($db);
        $this->blade = $blade;
    }

    // Show all students
    public function index()
    {
        $students = $this->student->all();
        echo $this->blade->render('students.index', compact('students'));
    }

    // Show create form
    public function create()
    {
        echo $this->blade->render('students.create');
    }

    // Store new student
    public function store()
    {
        $this->student->create(
            $_POST['name'],
            $_POST['email'],
            $_POST['course']
        );
        header("Location: index.php");
    }

    // Show edit form
    public function edit($id)
    {
        $student = $this->student->find($id);
        echo $this->blade->render('students.edit', compact('student'));
    }

    // Update student
    public function update($id)
    {
        $this->student->update(
            $id,
            $_POST['name'],
            $_POST['email'],
            $_POST['course']
        );
        header("Location: index.php");
    }

    // Delete student
    public function delete($id)
    {
        $this->student->delete($id);
        header("Location: index.php");
    }
}

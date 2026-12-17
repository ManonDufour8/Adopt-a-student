<?php

use Models\Student;

$studentModel = new Student();
$student = $studentModel->getRandomStudent() ?: [];

renderView('index', [
    'student' => $student,
]);
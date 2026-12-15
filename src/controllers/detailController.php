<?php

use Models\Student;

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    $fullName = 'Étudiant introuvable';
} else {
    $studentModel = new Student();
    $student = $studentModel->getById($id);
    $fullName = $student ? $student['full_name'] : 'Étudiant introuvable';
    $hook_sentence = $student ? $student['hook_sentence'] : '';
    $resume = $student ? $student['resume'] : '';
    $portfolio_url = $student ? $student['portfolio_url'] : '';
    $cv_picture = $student ? $student['cv_picture'] : '';
}

renderView('detail', [
    'fullName' => $fullName,
    'hook_sentence' => $hook_sentence,
    'resume' => $resume,
    'portfolio_url' => $portfolio_url,
    'cv_picture' => $cv_picture,
]);
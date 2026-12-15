<?php

use Models\Student;
use Models\Project;

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$title = 'Projet introuvable';
$description = '';
$studentName = '';

if ($id > 0) {
    $studentModel = new Student();
    $student = $studentModel->getById($id);
    $fullName = $student ? $student['full_name'] : 'Étudiant introuvable';
    $hook_sentence = $student ? $student['hook_sentence'] : '';
    $resume = $student ? $student['resume'] : '';
    $portfolio_url = $student ? $student['portfolio_url'] : '';
    $cv_picture = $student ? $student['cv_picture'] : '';

    $projectModel = new Project();
    $project = $projectModel->getByStudentId($id);
    $title = $project ? $project['title'] : '';
    $creation_date = $project ? $project['creation_date'] : '';
    $publication_date = $project ? $project['publication_date'] : '';
    $description = $project ? $project['description'] : '';
    $project_picture = $project ? $project['project_picture'] : '';
    $project_url = $project ? $project['project_url'] : '';
    $github_url = $project ? $project['github_url'] : '';
} else {
    $fullName = 'Étudiant introuvable';
}

renderView('detail', [
    'fullName' => $fullName,
    'hook_sentence' => $hook_sentence,
    'resume' => $resume,
    'portfolio_url' => $portfolio_url,
    'cv_picture' => $cv_picture,
    'title' => $title,
    'creation_date' => $creation_date,
    'publication_date' => $publication_date,
    'description' => $description,
    'project_picture' => $project_picture,
    'project_url' => $project_url,
    'github_url' => $github_url,
]);
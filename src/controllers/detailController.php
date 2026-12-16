<?php

use Models\Student;
use Models\Project;
use Models\Skill;

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

$students = null;
$projects = [];
$fullName = 'Étudiant introuvable';
$hook_sentence = '';
$resume = '';
$portfolio_url = '';
$cv_picture = '';
$student_picture = '';


$skillModel = new Skill();
$projectsList = [];

foreach ($projects as $project) {
    $project['skills'] = $skillModel->getSkillsByProjectId($project['project_id']);
    $projectsList[] = $project;
}


if ($id > 0) {
    $studentModel = new Student();
    $students = $studentModel->getById($id);

    if ($students) {
        $fullName = $students['full_name'] ?? '';
        $hook_sentence = $students['hook_sentence'] ?? '';
        $resume = $students['resume'] ?? '';
        $portfolio_url = $students['portfolio_url'] ?? '';
        $cv_picture = $students['cv_picture'] ?? '';
        $student_picture = $students['student_picture'] ?? '';
    } else {
        $fullName = 'Étudiant introuvable';
    }

    $projectModel = new Project();
    $projects = $projectModel->getByStudentId($id) ?: [];
}

renderView('detail', [
    'students' => $students,
    'projects' => $projects,
    'fullName' => $fullName,
    'hook_sentence' => $hook_sentence,
    'resume' => $resume,
    'portfolio_url' => $portfolio_url,
    'cv_picture' => $cv_picture,
    'student_picture' => $student_picture,
    'projectsList' => $projectsList
]);
<?php

use Models\Student;
use Models\Project;
use Models\Skill;

$id = 0;
if (!empty($_GET['id'])) {
    $id = (int) $_GET['id'];
}

$students = null;
$studentSkills = [];
$projects = [];
$otherStudents = [];
$otherProjects = [];
$fullName = 'Étudiant introuvable';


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

        $skillModel = new Skill();
        $studentSkills = $skillModel->getSkillsByStudentId($id);

        $projectModel = new Project();
        $rawProjects = $projectModel->getByStudentId($id) ?: [];

        foreach ($rawProjects as $project) {
            $project['skills'] = $skillModel->getSkillsByProjectId((int) $project['project_id']);
            $projects[] = $project;
        }

        $otherStudents = $studentModel->getOtherStudents($id, 2);

        $rawOtherProjects = $projectModel->getOtherProjects($id, 2);
        foreach ($rawOtherProjects as $otherProject) {
            $otherProject['skills'] = $skillModel->getSkillsByProjectId((int) $otherProject['project_id']);
            $otherProjects[] = $otherProject;
        }
    }
}

renderView('detail', [
    'students' => $students,
    'studentSkills' => $studentSkills,
    'projects' => $projects,
    'otherStudents' => $otherStudents,
    'otherProjects' => $otherProjects,
    'fullName' => $fullName,
]);

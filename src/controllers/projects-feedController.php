<?php

use Models\Project;
use Models\Skill;

$projectModel = new Project();
$projects = $projectModel->getAllProjects() ?: [];

$skillModel = new Skill();

foreach ($projects as &$project) {
    $studentId = (int) ($project['student_id'] ?? 0);
    $skillsForStudent = $studentId > 0 ? $skillModel->getSkillsByStudentId($studentId) : [];

    $project['skill_name'] = $skillsForStudent[0]['skill_name'] ?? '';
}
unset($project);

renderView('projects-feed', [
    'projects' => $projects,
]);
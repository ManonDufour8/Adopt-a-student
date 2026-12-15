<?php

use Models\Project;
use Models\Skill;

$projectModel = new Project();
$projects = $projectModel->getAllProjects() ?: [];

$skillModel = new Skill();

foreach ($projects as &$project) {
    $studentId = (int) ($project['student_id'] ?? 0);
    $skill = $studentId > 0 ? $skillModel->getSkillsByStudentId($studentId) : null;
    $project['skill_name'] = $skill['skill_name'] ?? '';
}
unset($project);

renderView('projects-feed', [
    'projects' => $projects,
]);
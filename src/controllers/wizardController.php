<?php

use Models\Contract;
use Models\Level;
use Models\Skill;
use Models\Specialty;
use Models\Student;

$contractModel = new Contract();
$levelModel = new Level();
$skillModel = new Skill();
$specialtyModel = new Specialty();
$studentModel = new Student();

$contracts = $contractModel->getAllContracts();
$levels = $levelModel->getAllLevels();
$skills = $skillModel->getAllSkills();
$specialties = $specialtyModel->getAllSpecialties();

$error = [];
$students = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $studentModel->setSpecialtyId($_POST['research'] ?? '');
    } catch (\Exception $e) {
        $error['research'] = $e->getMessage();
    }

    try {
        $studentModel->setSkillId($_POST['skill'] ?? '');
    } catch (\Exception $e) {
        $error['skill'] = $e->getMessage();
    }

    try {
        $studentModel->setLevelId($_POST['level'] ?? '');
    } catch (\Exception $e) {
        $error['level'] = $e->getMessage();
    }

    try {
        $studentModel->setContractId($_POST['contract'] ?? '');
    } catch (\Exception $e) {
        $error['contract'] = $e->getMessage();
    }

    if (empty($error)) {
        try {
            $rawStudents = $studentModel->filterStudents(
                $studentModel->getSpecialtyId(),
                $studentModel->getLevelId(),
                $studentModel->getSkillId(),
                $studentModel->getContractId()
            );

            $students = [];
            foreach ($rawStudents as $student) {
                $student['skills'] = $skillModel->getSkillsByStudentId((int) $student['student_id']);
                $students[] = $student;
            }
        } catch (\Exception $e) {
            $error['global'] = $e->getMessage();
        }
    }
}

renderView('wizard', [
    'specialties' => $specialties,
    'levels' => $levels,
    'skills' => $skills,
    'contracts' => $contracts,
    'students' => $students,
    'error' => $error,
]);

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
    $specialtyId = filter_input(INPUT_POST, 'research', FILTER_VALIDATE_INT);
    $levelId = filter_input(INPUT_POST, 'level', FILTER_VALIDATE_INT);
    $skillId = filter_input(INPUT_POST, 'skill', FILTER_VALIDATE_INT);
    $contractId = filter_input(INPUT_POST, 'contract', FILTER_VALIDATE_INT);

    if (!$specialtyId) {
        $error['research'] = "La spécialité est requise .";
    }
    if (!$levelId) {
        $error['level'] = "Le niveau est requis.";
    }
    if (!$skillId) {
        $error['skill'] = "La compétence est requise.";
    }
    if (!$contractId) {
        $error['contract'] = "Le contrat est requis.";
    }

    if (empty($error)) {
        try {
            $students = $studentModel->filterStudents($specialtyId, $levelId, $skillId, $contractId);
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
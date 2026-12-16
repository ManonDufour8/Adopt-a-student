<?php

use Models\Student;

$contract = '';
if (!empty($_GET['contract'])) {
	$contract = $_GET['contract'];
}

$level = '';
if (!empty($_GET['level'])) {
	$level = $_GET['level'];
}

$specialty = '';
if (!empty($_GET['specialty'])) {
	$specialty = trim($_GET['specialty']);
}

$students = new Student();
$all_stud = $students->getAllStudents($contract, $level, $specialty) ?: [];


renderView('profiles-feed', [
    'all_stud' => $all_stud,
    'contract' => $contract,
    'level' => $level,
    'specialty' => $specialty
]);
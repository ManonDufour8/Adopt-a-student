<?php

// $error = [];

// if ($_SERVER['REQUEST_METHOD'] === 'POST') {
// 	$user = new Models\User();

// 	try {
// 		$user->setUsername($_POST['username']);
// 	} catch (\Exception $e) {
// 		$error['username'] = $e->getMessage();
// 	}
// 	try {
// 		$user->setEmail($_POST['email']);
// 	} catch (\Exception $e) {
// 		$error['email'] = $e->getMessage();
// 	}
// 	try {
// 		$user->setPassword($_POST['password']);
// 	} catch (\Exception $e) {
// 		$error['password'] = $e->getMessage();
// 	}

// 	if (empty($error)) {
// 		try {
//             $cate->register();
// 			header('Location: /oui');
// 			exit;
// 		} catch (\Exception $e) {
//             $error['global'] = $e->getMessage();
// 		}
// 	}
// }

renderView('index', [
	// 'error' => $error,
]);

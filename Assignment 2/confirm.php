<?php
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}
require_once __DIR__ . '/fields.php';
foreach ($fields as $key => [$label, $type, $options]) {
    $value = $values[$key];
    if ($value === '' && $key !== 'notes') {
        $errors[$key] = 'This field is required.';
    } elseif ($type === 'select') {
        if (!in_array($value, $options, true)) {
            $errors[$key] = 'Choose one of the listed options.';
        }
    } elseif (!preg_match('/^.{0,' . $options . '}\z/u', $value)) {
        $errors[$key] = 'Check the length of this entry.';
    } elseif ($key === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
        $errors[$key] = 'Enter a valid email address.';
    } elseif ($key === 'phone' && !preg_match('/^[6-9][0-9]{9}$/', $value)) {
        $errors[$key] = 'Enter a 10-digit Indian mobile number.';
    } elseif (in_array($key, ['name','city']) && !preg_match("/^\p{L}[\p{L}\p{M} .’'-]*$/u", $value)) {
        $errors[$key] = 'Use letters, spaces, periods, apostrophes or hyphens.';
    } elseif ($key === 'college' && !preg_match('/\p{L}/u', $value)) {
        $errors[$key] = 'Enter a college or organisation name.';
    }
}
if (!$agreed) {
    $errors['agree'] = 'Please confirm your details.';
}
if ($errors) {
    http_response_code(422);
    include __DIR__ . '/index.php';
    exit;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Confirmation | CyberWise</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header><div class="wrap bar">
<a class="logo" href="index.php"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2Q7 5 3 5Q3 18 12 22Q21 18 21 5Q17 5 12 2Z" fill="currentColor"/><path d="m8 12 3 3 5-6" stroke="white"/></svg>CyberWise</a>
<strong>Training registration</strong>
</div></header>
<main class="wrap">

<div class="narrow">
<small>Cybersecurity training</small>
<h1>Registration successful</h1>
<p>Thank you, <?= escape($values['name']) ?>. Your training registration is complete.</p>
<section class="panel"><h2>Registration details</h2>
<table>
<?php foreach ($fields as $key => $field): ?>
<tr><th scope="row"><?= $key === 'notes' ? 'Learning goals' : $field[0] ?></th><td><?= $values[$key] === '' ? 'None specified' : escape($values[$key]) ?></td></tr>
<?php endforeach ?>
<tr><th scope="row">Details confirmed</th><td>Yes</td></tr>
</table></section>
<p><a href="index.php">New registration</a></p>
</div>

</main>
<footer><div class="wrap bar"><strong>CyberWise</strong><span>BCSL504 Web Technology Lab</span></div></footer>
</body>
</html>

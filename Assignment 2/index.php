<?php require_once __DIR__ . '/fields.php'; ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Register | CyberWise</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header><div class="wrap bar">
<a class="logo" href="index.php"><svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2Q7 5 3 5Q3 18 12 22Q21 18 21 5Q17 5 12 2Z" fill="currentColor"/><path d="m8 12 3 3 5-6" stroke="white"/></svg>CyberWise</a>
<strong>Training registration</strong>
</div></header>
<main class="wrap">

<div class="narrow">
<small>Training registration</small>
<h1>Cybersecurity training</h1>
<p>Choose a topic and a session that fits your schedule. All fields except learning goals are required.</p>
<form action="confirm.php" method="post" class="panel" id="registration">
<?php if ($errors): ?><p class="error" role="alert">Please correct the highlighted fields.</p><?php endif ?>
<?php foreach ($fields as $key => [$label, $type, $options]): ?>
    <?php if ($key === 'name' || $key === 'course'): ?>
        <?php if ($key === 'course'): ?></div></fieldset><?php endif ?>
        <fieldset><legend><?= $key === 'name' ? 'Personal details' : 'Training preferences' ?></legend>
        <div class="fields">
    <?php endif ?>
    <div>
        <label for="<?= $key ?>"><?= $label ?></label>
        <?php if ($type === 'select'): ?>
            <select id="<?= $key ?>" name="<?= $key ?>" required aria-describedby="<?= $key ?>-error">
                <option value="">Select an option</option>
                <?php foreach ($options as $option): ?>
                    <option <?= $values[$key] === $option ? 'selected' : '' ?>><?= escape($option) ?></option>
                <?php endforeach ?>
            </select>
        <?php else: ?>
            <input type="<?= $type ?>" name="<?= $key ?>" id="<?= $key ?>" maxlength="<?= $options ?>"
                value="<?= escape($values[$key]) ?>" aria-describedby="<?= $key ?>-error"
                <?= $key !== 'notes' ? 'required' : '' ?>>
        <?php endif ?>
        <span id="<?= $key ?>-error" class="error"><?= $errors[$key] ?? '' ?></span>
    </div>
<?php endforeach ?>
</div></fieldset>
<label><input type="checkbox" name="agree" id="agree" value="yes" required aria-describedby="agree-error" <?= $agreed ? 'checked' : '' ?>>I confirm that my details are correct.</label>
<span class="error" id="agree-error"><?= $errors['agree'] ?? '' ?></span>
<button class="btn">Submit registration</button>
</form></div>

</main>
<footer><div class="wrap bar"><strong>CyberWise</strong><span>BCSL504 Web Technology Lab</span></div></footer>
<script src="jquery.min.js"></script>
<script src="validate.js"></script></body>
</html>

<?php
$fields = [
    'name' => ['Full name', 'text', 80],
    'email' => ['Email address', 'email', 120],
    'phone' => ['Mobile number (India)', 'tel', 10],
    'city' => ['City', 'text', 60],
    'college' => ['College or organisation', 'text', 100],
    'role' => ['Occupation', 'select', ['Student', 'Educator', 'Working professional', 'Other']],
    'course' => ['Training topic', 'select', ['Phishing awareness', 'Account security', 'Device security']],
    'level' => ['Experience level', 'select', ['Beginner', 'Intermediate', 'Advanced']],
    'mode' => ['Training mode', 'select', ['Online', 'In person']],
    'slot' => ['Preferred session (IST)', 'select', ['Weekdays, 5–6 pm', 'Saturday, 10–11 am']],
    'notes' => ['Learning goals (optional)', 'text', 200]
];
function escape($value) {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
$values = [];
$errors = [];
foreach ($fields as $key => $field) {
    $raw = $_POST[$key] ?? '';
    $values[$key] = is_string($raw) ? trim($raw) : '';
}
$agreed = ($_POST['agree'] ?? '') === 'yes';

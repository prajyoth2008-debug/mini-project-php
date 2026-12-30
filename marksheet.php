<?php

// Put the subjects and maximum marks in this list.
$subjects = [
    [
        'code' => 'CC309',
        'name' => 'DIGITAL ELECTRONICS',
        'theoryMax' => 75,
        'testMax' => 25,
        'practicalMax' => 25,
        'termMax' => 25,
    ],
    [
        'code' => 'CM301',
        'name' => 'COMPUTER ORGANIZATION',
        'theoryMax' => 75,
        'testMax' => 25,
        'practicalMax' => 0,
        'termMax' => 0,
    ],
    [
        'code' => 'CM302',
        'name' => 'OPERATING SYSTEMS',
        'theoryMax' => 75,
        'testMax' => 25,
        'practicalMax' => 0,
        'termMax' => 25,
    ],
    [
        'code' => 'CM303',
        'name' => 'COMPUTER PROGRAMMING',
        'theoryMax' => 75,
        'testMax' => 25,
        'practicalMax' => 25,
        'termMax' => 25,
    ],
    [
        'code' => 'CM304',
        'name' => 'WEB DESIGNING',
        'theoryMax' => 75,
        'testMax' => 25,
        'practicalMax' => 25,
        'termMax' => 25,
    ],
    [
        'code' => 'CM305',
        'name' => 'COMPUTER LABORATORY-I',
        'theoryMax' => 0,
        'testMax' => 0,
        'practicalMax' => 50,
        'termMax' => 25,
    ],
];

// This function safely displays text inside the webpage.
function safeText($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Read a mark from the form. If it is missing, use zero.
function readMark($fieldName)
{
    if (isset($_POST[$fieldName])) {
        return (int) $_POST[$fieldName];
    }

    return 0;
}

$studentName = $_POST['name'] ?? '';
$seatNumber = $_POST['seat'] ?? '';
$enrollmentNumber = $_POST['enroll'] ?? '';
$exam = $_POST['exam'] ?? 'NOV/2026';
$semester = $_POST['semester'] ?? 'Third';
$college = $_POST['college'] ?? 'AGNEL POLYTECHNIC, VERNA';
$department = $_POST['department'] ?? 'COMPUTER ENGINEERING';

$results = [];
$allMarks = 0;
$allMaximumMarks = 0;
$anySubjectFailed = false;

// Calculate the marks for each subject.
foreach ($subjects as $number => $subject) {
    $theory = readMark('theory_' . $number);
    $test = readMark('test_' . $number);
    $practical = readMark('practical_' . $number);
    $term = readMark('term_' . $number);

    $subjectMarks = $theory + $test + $practical + $term;
    $subjectMaximum = $subject['theoryMax']
        + $subject['testMax']
        + $subject['practicalMax']
        + $subject['termMax'];

    $hasTooManyMarks = false;

    if ($theory > $subject['theoryMax']) {
        $hasTooManyMarks = true;
    }
    if ($test > $subject['testMax']) {
        $hasTooManyMarks = true;
    }
    if ($practical > $subject['practicalMax']) {
        $hasTooManyMarks = true;
    }
    if ($term > $subject['termMax']) {
        $hasTooManyMarks = true;
    }

    $passMark = ceil($subjectMaximum * 0.40);
    $subjectFailed = $subjectMarks < $passMark || $hasTooManyMarks;

    if ($subjectFailed) {
        $anySubjectFailed = true;
    }

    $results[] = [
        'subject' => $subject,
        'theory' => $theory,
        'test' => $test,
        'practical' => $practical,
        'term' => $term,
        'subjectMarks' => $subjectMarks,
        'subjectMaximum' => $subjectMaximum,
        'subjectFailed' => $subjectFailed,
        'hasTooManyMarks' => $hasTooManyMarks,
    ];

    $allMarks += $subjectMarks;
    $allMaximumMarks += $subjectMaximum;
}

$percentage = 0;
if ($allMaximumMarks > 0) {
    $percentage = ($allMarks / $allMaximumMarks) * 100;
}

if ($anySubjectFailed) {
    $finalResult = 'Fail';
} elseif ($percentage >= 75) {
    $finalResult = 'Distinction';
} elseif ($percentage >= 60) {
    $finalResult = 'First Class';
} elseif ($percentage >= 45) {
    $finalResult = 'Second Class';
} else {
    $finalResult = 'Pass Class';
}

$showSheet = ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';

<?php
require __DIR__ . '/marksheet.php';
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sample Marksheet Maker</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<main class="page">

<?php if (!$showSheet): ?>

    <section class="card">
        <h1>Sample Marksheet Maker</h1>
        <p>Enter the student details and marks below.</p>

        <form method="post">
            <h2>Student details</h2>

            <label>
                Student name
                <input type="text" name="name" required>
            </label>

            <label>
                Seat number
                <input type="text" name="seat">
            </label>

            <label>
                Enrollment number
                <input type="text" name="enroll">
            </label>

            <label>
                Exam month/year
                <input type="text" name="exam" value="NOV/2026">
            </label>

            <label>
                Semester
                <input type="text" name="semester" value="Third">
            </label>

            <label>
                College
                <input type="text" name="college" value="AGNEL POLYTECHNIC, VERNA">
            </label>

            <label>
                Department
                <input type="text" name="department" value="COMPUTER ENGINEERING">
            </label>

            <h2>Enter marks</h2>

            <table>
                <thead>
                    <tr>
                        <th>Subject</th>
                        <th>Theory</th>
                        <th>Test</th>
                        <th>Practical</th>
                        <th>Termwork</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subjects as $number => $subject): ?>
                        <tr>
                            <td>
                                <?= safeText($subject['code']) ?>
                                <?= safeText($subject['name']) ?>
                            </td>

                            <?php foreach (['theory', 'test', 'practical', 'term'] as $component): ?>
                                <?php
                                $maximumName = $component . 'Max';
                                $componentMaximum = $subject[$maximumName];
                                ?>
                                <td>
                                    <?php if ($componentMaximum > 0): ?>
                                        <input
                                            type="number"
                                            min="0"
                                            max="<?= $componentMaximum ?>"
                                            name="<?= $component ?>_<?= $number ?>"
                                        >
                                        <small>out of <?= $componentMaximum ?></small>
                                    <?php else: ?>
                                        —
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>

            <button type="submit">Create marksheet</button>
        </form>
    </section>

<?php else: ?>

    <section class="sheet">
        <p class="sample">SAMPLE — NOT OFFICIAL</p>
        <h1>Board of Technical Education, Goa</h1>
        <h2>Result Sheet</h2>

        <p>Exam: <b><?= safeText($exam) ?></b>
            &nbsp; Semester: <b><?= safeText($semester) ?></b></p>
        <p>College: <b><?= safeText($college) ?></b></p>
        <p>Department: <b><?= safeText($department) ?></b></p>
        <p>Seat number: <b><?= safeText($seatNumber ?: '—') ?></b></p>
        <p>Enrollment number: <b><?= safeText($enrollmentNumber ?: '—') ?></b></p>
        <p>Student name: <b><?= safeText($studentName ?: '—') ?></b></p>

        <table>
            <thead>
                <tr>
                    <th>Subject</th>
                    <th>Theory</th>
                    <th>Test</th>
                    <th>Practical</th>
                    <th>Termwork</th>
                    <th>Total</th>
                    <th>Result</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $row): ?>
                    <tr>
                        <td>
                            <?= safeText($row['subject']['code']) ?>
                            <?= safeText($row['subject']['name']) ?>
                        </td>
                        <td><?= $row['theory'] ?> / <?= $row['subject']['theoryMax'] ?></td>
                        <td><?= $row['test'] ?> / <?= $row['subject']['testMax'] ?></td>
                        <td><?= $row['practical'] ?> / <?= $row['subject']['practicalMax'] ?></td>
                        <td><?= $row['term'] ?> / <?= $row['subject']['termMax'] ?></td>
                        <td><?= $row['subjectMarks'] ?> / <?= $row['subjectMaximum'] ?></td>
                        <td><?= $row['subjectFailed'] ? 'FAIL' : 'PASS' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <p>Maximum marks: <b><?= $allMaximumMarks ?></b></p>
        <p>Marks obtained: <b><?= $allMarks ?></b></p>
        <p>Percentage: <b><?= number_format($percentage, 2) ?>%</b></p>
        <p>Overall result: <b><?= safeText($finalResult) ?></b></p>

        <button type="button" onclick="window.print()">Print / Save PDF</button>
        <a href="index.php">Enter marks again</a>
    </section>

<?php endif; ?>

</main>
</body>
</html>

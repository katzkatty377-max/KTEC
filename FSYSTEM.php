<?php

/*
 * Student Grade Management System (console version)
 * Run with:  php student_grades.php
 *
 * Concepts used (from the module): constants, variables, arrays, strings,
 * decisions (if / switch), loops (for / foreach / while / do-while),
 * user-defined functions, input validation, and text-file processing.
 */

// -------------------------
// Constants
// -------------------------

const PASSING_GRADE = 75;
const DATA_FILE = "students.txt";
const GRADE_COUNT = 3;

// -------------------------
// Functions: input helpers
// -------------------------

// Reads one line from the keyboard, trimmed. Exits cleanly if input ends.
function readInput($prompt) {
    echo $prompt;
    $line = fgets(STDIN);

    if ($line === false) {
        echo "\nNo more input. Goodbye!\n";
        exit;
    }

    return trim($line);
}

// Keeps asking until the user types a valid name.
function readName($prompt) {
    while (true) {
        $name = readInput($prompt);

        if ($name === "") {
            echo "Name cannot be empty.\n";
        } elseif (strpos($name, "|") !== false) {
            echo "Name cannot contain the | character.\n";
        } else {
            return $name;
        }
    }
}

// Keeps asking until the user types a number from 0 to 100.
function readGrade($prompt) {
    while (true) {
        $input = readInput($prompt);

        if (!is_numeric($input)) {
            echo "Please enter a number.\n";
        } elseif ($input < 0 || $input > 100) {
            echo "Grade must be between 0 and 100.\n";
        } else {
            return floatval($input);
        }
    }
}

// -------------------------
// Functions: core logic
// -------------------------

// Accepts three grades and returns them as an array.
function enterGrades() {
    $grades = [];

    for ($i = 1; $i <= GRADE_COUNT; $i++) {
        $grades[] = readGrade("Enter grade $i: ");
    }

    return $grades;
}

function calculateAverage($grades) {
    if (count($grades) === 0) {
        return 0;
    }

    $total = 0;

    foreach ($grades as $grade) {
        $total += $grade;
    }

    return $total / count($grades);
}

function determineRemark($average) {
    if ($average >= PASSING_GRADE) {
        return "Passed";
    }

    return "Failed";
}

// Builds one student record (an associative array).
function createStudent($name, $grades) {
    $average = calculateAverage($grades);

    return [
        "name"    => $name,
        "grades"  => $grades,
        "average" => $average,
        "remark"  => determineRemark($average)
    ];
}

// Returns the index of a student with this exact name, or -1 if none.
function findStudentIndex($students, $name) {
    foreach ($students as $index => $student) {
        if (strtolower($student["name"]) === strtolower($name)) {
            return $index;
        }
    }

    return -1;
}

// -------------------------
// Functions: display
// -------------------------

function displayStudent($student) {
    echo "Name    : " . $student["name"] . "\n";
    echo "Grades  : " . implode(", ", $student["grades"]) . "\n";
    echo "Average : " . number_format($student["average"], 2) . "\n";
    echo "Remark  : " . $student["remark"] . "\n";
}

function displayMenu() {
    echo "\n";
    echo "==============================\n";
    echo "STUDENT GRADE MANAGEMENT SYSTEM\n";
    echo "==============================\n";
    echo "1. Add Student\n";
    echo "2. Enter Grades\n";
    echo "3. Calculate Average\n";
    echo "4. Determine Remark\n";
    echo "5. Display Students\n";
    echo "6. Search Student\n";
    echo "7. Update Student\n";
    echo "8. Exit\n";
}

// -------------------------
// Functions: file processing
// -------------------------

// Each line in the file looks like:  Maria|85|90|88
function saveStudents($students) {
    $lines = "";

    foreach ($students as $student) {
        $lines .= $student["name"] . "|" . implode("|", $student["grades"]) . "\n";
    }

    $result = file_put_contents(DATA_FILE, $lines);

    if ($result === false) {
        echo "Warning: could not save to " . DATA_FILE . ".\n";
    }
}

function loadStudents() {
    $students = [];

    if (!file_exists(DATA_FILE)) {
        return $students;
    }

    $lines = file(DATA_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    if ($lines === false) {
        echo "Warning: could not read " . DATA_FILE . ".\n";
        return $students;
    }

    foreach ($lines as $line) {
        $parts = explode("|", $line);
        $name = array_shift($parts);
        $grades = array_map("floatval", $parts);
        $students[] = createStudent($name, $grades);
    }

    return $students;
}

// -------------------------
// Functions: menu actions
// -------------------------

// Menu 1: asks for a name, then the three grades.
function addStudent(&$students) {
    echo "\n--- Add Student ---\n";
    $name = readName("Enter student name: ");

    if (findStudentIndex($students, $name) !== -1) {
        echo "A student named \"$name\" already exists.\n";
        return;
    }

    $grades = enterGrades();
    $student = createStudent($name, $grades);
    $students[] = $student;
    saveStudents($students);

    echo "\nStudent added!\n";
    displayStudent($student);
}

// Menu 2: re-enter the three grades of an existing student.
function enterGradesForStudent(&$students) {
    echo "\n--- Enter Grades ---\n";
    $name = readName("Enter student name: ");
    $index = findStudentIndex($students, $name);

    if ($index === -1) {
        echo "Student not found.\n";
        return;
    }

    $grades = enterGrades();
    $students[$index] = createStudent($students[$index]["name"], $grades);
    saveStudents($students);

    echo "\nGrades updated!\n";
    displayStudent($students[$index]);
}

// Menu 3: shows the average of one student.
function showAverage($students) {
    echo "\n--- Calculate Average ---\n";
    $name = readName("Enter student name: ");
    $index = findStudentIndex($students, $name);

    if ($index === -1) {
        echo "Student not found.\n";
        return;
    }

    $average = calculateAverage($students[$index]["grades"]);
    echo $students[$index]["name"] . "'s average: " . number_format($average, 2) . "\n";
}

// Menu 4: shows Passed / Failed for one student.
function showRemark($students) {
    echo "\n--- Determine Remark ---\n";
    $name = readName("Enter student name: ");
    $index = findStudentIndex($students, $name);

    if ($index === -1) {
        echo "Student not found.\n";
        return;
    }

    $average = calculateAverage($students[$index]["grades"]);
    echo $students[$index]["name"] . ": " . determineRemark($average)
        . " (average " . number_format($average, 2) . ", passing is " . PASSING_GRADE . ")\n";
}

// Menu 5: lists every recorded student.
function displayAllStudents($students) {
    echo "\n--- All Students ---\n";

    if (count($students) === 0) {
        echo "No students recorded yet.\n";
        return;
    }

    foreach ($students as $index => $student) {
        echo "\nStudent #" . ($index + 1) . "\n";
        displayStudent($student);
    }

    echo "\nTotal students: " . count($students) . "\n";
}

// Menu 6: finds students whose name contains the search text.
function searchStudent($students) {
    echo "\n--- Search Student ---\n";
    $keyword = readName("Enter name to search: ");
    $found = 0;

    foreach ($students as $student) {
        if (stripos($student["name"], $keyword) !== false) {
            echo "\n";
            displayStudent($student);
            $found++;
        }
    }

    if ($found === 0) {
        echo "No student found matching \"$keyword\".\n";
    } else {
        echo "\nMatches found: $found\n";
    }
}

// Menu 7: changes a student's name.
function updateStudent(&$students) {
    echo "\n--- Update Student ---\n";
    $oldName = readName("Enter the current name: ");
    $index = findStudentIndex($students, $oldName);

    if ($index === -1) {
        echo "Student not found.\n";
        return;
    }

    $newName = readName("Enter the new name: ");
    $existing = findStudentIndex($students, $newName);

    if ($existing !== -1 && $existing !== $index) {
        echo "Another student already uses that name.\n";
        return;
    }

    $students[$index]["name"] = $newName;
    saveStudents($students);

    echo "Name updated to \"$newName\".\n";
}

// -------------------------
// Main Program
// -------------------------

$students = loadStudents();

do {
    displayMenu();
    $input = readInput("Enter your choice: ");

    // Validation: only whole numbers are accepted as menu choices.
    if (!ctype_digit($input)) {
        echo "Invalid choice. Please enter a number from 1 to 8.\n";
        $choice = 0;
        continue;
    }

    $choice = intval($input);

    switch ($choice) {
        case 1:
            addStudent($students);
            break;

        case 2:
            enterGradesForStudent($students);
            break;

        case 3:
            showAverage($students);
            break;

        case 4:
            showRemark($students);
            break;

        case 5:
            displayAllStudents($students);
            break;

        case 6:
            searchStudent($students);
            break;

        case 7:
            updateStudent($students);
            break;

        case 8:
            echo "Goodbye!\n";
            break;

        default:
            echo "Invalid choice. Please enter a number from 1 to 8.\n";
    }

} while ($choice !== 8);

?>
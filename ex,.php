<?php

// COMPUTER RENTAL SESSION TRACKER SYSTEM

// CONSTANT
const RATE_PER_HOUR = 20;

// ARRAY: List of 5 computers
$computers = [
    1 => "Available",
    2 => "Available",
    3 => "Available",
    4 => "Available",
    5 => "Available"
];

// FUNCTION 1: Display computer status
function showComputers($computers) {
    echo "\nCOMPUTER STATUS\n";

    foreach ($computers as $number => $status) {
        echo "Computer $number: $status\n";
    }
}

// FUNCTION 2: Validate number input
function getValidNumber($message, $min, $max) {
    do {
        echo $message;
        $number = trim(fgets(STDIN));

        if (!is_numeric($number) || $number < $min || $number > $max) {
            echo "Invalid input. Try again.\n";
        } else {
            return (int)$number;
        }
    } while (true);
}

// FUNCTION 3: Calculate rental fee
function calculateTotal($hours) {
    return $hours * RATE_PER_HOUR;
}

// FUNCTION 4: Save rental record
function saveRecord($record) {
    $file = "rental_records.txt";

    // Add the heading only if the file is empty or does not exist
    if (!file_exists($file) || filesize($file) == 0) {
        $record = "======================================\n"
                . "       COMPUTER RENTAL RECORDS\n"
                . "======================================\n"
                . $record;
    }

    $result = file_put_contents($file, $record, FILE_APPEND);

    if ($result === false) {
        echo "Unable to save record.\n";
    } else {
        echo "Record saved successfully!\n";
    }
}

// MAIN PROGRAM
echo "======================================\n";
echo "       COMPUTER RENTAL RECORDS\n";
echo "======================================\n";
echo "Welcome to the Computer Rental System!\n";
echo "--------------------------------------\n";
echo "Price per hour: PHP " . RATE_PER_HOUR . "\n";

do {
    showComputers($computers);

    // Select computer
    $choice = getValidNumber(
        "\nSelect computer (1-5): ", 1, 5
    );

    if ($computers[$choice] == "Occupied") {
        echo "Sorry! This computer is occupied.\n";
    } else {

        // Customer information
        do {
            echo "Enter customer name: ";
            $name = trim(fgets(STDIN));

            if ($name == "") {
                echo "Name cannot be empty.\n";
            }
        } while ($name == "");

        $name = ucwords(strtolower($name));

        // Rental hours
        $hours = getValidNumber(
            "Enter rental hours (1-12): ", 1, 12
        );

        // Calculate total
        $total = calculateTotal($hours);

        // Update computer status
        $computers[$choice] = "Occupied";

        // Display receipt
        echo "\n----- RENTAL RECEIPT -----\n";
        echo "Customer: $name\n";
        echo "Computer: $choice\n";
        echo "Hours: $hours\n";
        echo "Rate per hour: PHP " . RATE_PER_HOUR . "\n";
        echo "Total: PHP " . number_format($total, 2) . "\n";
        echo "Status: Occupied\n";

        // Prepare and save record
        $record = "Customer: $name\n";
        $record .= "Computer: $choice\n";
        $record .= "Hours: $hours\n";
        $record .= "Fee: P$total\n";
        $record .= "Status: Active\n";
        $record .= "------------------------------------\n";


        saveRecord($record);
    }

    echo "\nRent another computer? (Yes/No): ";
    $again = strtoupper(trim(fgets(STDIN)));

} while ($again == "Yes");

echo "\nThank you for using the system!\n";

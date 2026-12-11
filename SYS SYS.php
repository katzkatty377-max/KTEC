
<?php

// COMPUTER RENTAL SESSION TRACKER SYSTEM

// 1. CONSTANTS
const RATE_PER_HOUR = 20;
const TOTAL_COMPUTERS = 5;

// Computer availability
$computers = array_fill(1, TOTAL_COMPUTERS, "AVAILABLE");


// 2. CALCULATE RENTAL FEE
function calculateRental($hours) {
    return $hours * RATE_PER_HOUR;
}


// 3. SAVE RENTAL RECORD
function saveRecord($record) {
    $file = "rental_records.txt";

    if (!file_exists($file)) {
        file_put_contents($file, "========== COMPUTER RENTAL RECORDS ==========\n");
    }

    $data = "Customer Name: " . $record["name"] . "\n";
    $data .= "Computer Number: " . $record["computer"] . "\n";
    $data .= "Hours Used: " . $record["hours"] . "\n";
    $data .= "Total Fee: PHP " . number_format($record["total"], 2) . "\n";
    $data .= "---------------------------------------------\n";

    file_put_contents($file, $data, FILE_APPEND);

    echo "Rental record saved successfully!\n";
}


// 4. VIEW RENTAL RECORDS
function viewRecords() {
    echo "\n========== RENTAL HISTORY ==========\n";

    if (file_exists("rental_records.txt")) {
        echo file_get_contents("rental_records.txt");
    } else {
        echo "No rental records found.\n";
    }
}


// 5. VIEW COMPUTER AVAILABILITY
function viewComputers($computers) {
    echo "\n====== COMPUTER AVAILABILITY ======\n";

    foreach ($computers as $number => $status) {
        echo "Computer $number: $status\n";
    }
}


// 6. MAIN PROGRAM
do {

    echo "\n====================================\n";
    echo "   COMPUTER RENTAL TRACKER SYSTEM\n";
    echo "====================================\n";
    echo "1. Add Rental Session\n";
    echo "2. View Rental Records\n";
    echo "3. View Computer Availability\n";
    echo "4. Release Computer\n";
    echo "5. Exit\n";
    echo "====================================\n";

    echo "Enter your choice: ";
    $choice = trim(fgets(STDIN));

    switch ($choice) {

        case "1":

            echo "\nEnter customer name: ";
            $name = trim(fgets(STDIN));

            if ($name == "") {
                echo "Name cannot be empty!\n";
                break;
            }

            $name = ucwords(strtolower($name));

            echo "Enter computer number (1-5): ";
            $computer = trim(fgets(STDIN));

            if (!is_numeric($computer) || $computer < 1 || $computer > 5) {
                echo "Invalid computer number!\n";
                break;
            }

            $computer = intval($computer);

            if ($computers[$computer] == "OCCUPIED") {
                echo "Sorry! Computer $computer is OCCUPIED.\n";
                break;
            }

            echo "Computer $computer is AVAILABLE.\n";

            echo "Enter rental hours (1-24): ";
            $hours = trim(fgets(STDIN));

            if (!is_numeric($hours) || $hours < 1 || $hours > 24) {
                echo "Invalid rental hours!\n";
                break;
            }

            $hours = floatval($hours);
            $total = calculateRental($hours);

            $record = [
                "name" => $name,
                "computer" => $computer,
                "hours" => $hours,
                "total" => $total
            ];

            $computers[$computer] = "OCCUPIED";

            echo "\n========== RENTAL RECEIPT ==========\n";
            echo "Customer Name: $name\n";
            echo "Computer No.: $computer\n";
            echo "Hours Used: $hours\n";
            echo "Rate per Hour: PHP " . RATE_PER_HOUR . "\n";
            echo "Total Fee: PHP " . number_format($total, 2) . "\n";
            echo "Computer Status: OCCUPIED\n";
            echo "====================================\n";

            saveRecord($record);

            break;


        case "2":
            viewRecords();
            break;


        case "3":
            viewComputers($computers);
            break;


        case "4":

            echo "Enter computer number to release (1-5): ";
            $computer = trim(fgets(STDIN));

            if (!is_numeric($computer) || $computer < 1 || $computer > 5) {
                echo "Invalid computer number!\n";
                break;
            }

            $computer = intval($computer);

            if ($computers[$computer] == "AVAILABLE") {
                echo "Computer $computer is already AVAILABLE.\n";
            } else {
                $computers[$computer] = "AVAILABLE";
                echo "Computer $computer is now AVAILABLE.\n";
            }

            break;


        case "5":
            echo "\nThank you for using the system!\n";
            echo "Program ended.\n";
            break;


        default:
            echo "Invalid choice! Please select 1-5.\n";
    }

} while ($choice != "5");

?>

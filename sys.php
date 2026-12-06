
<?php
// COMPUTER RENTAL SESSION TRACKER

const PRICE_PER_HOUR = 20;

$computers = [
    ["number" => 1, "status" => "Available"],
    ["number" => 2, "status" => "Available"],
    ["number" => 3, "status" => "Available"],
    ["number" => 4, "status" => "Available"],
    ["number" => 5, "status" => "Available"]
];

$rentals = [];
$totalSales = 0;

// FUNCTION 1: DISPLAY COMPUTERS
function displayComputers($computers) {
    foreach ($computers as $computer) {
        echo "Computer " . $computer["number"] . " - " . $computer["status"] . "\n";
    }
}

// FUNCTION 2: CALCULATE RENTAL FEE
function calculateFee($hours) {
    return $hours * PRICE_PER_HOUR;
}

// FUNCTION 3: SAVE RENTAL RECORDS
function saveRecords($rentals) {
    $file = fopen("rental_records.txt", "w");
    if ($file == false) {
        echo "Unable to save records!\n";
        return;
    }
    foreach ($rentals as $rental) {
        fwrite($file, $rental["name"] . " | Computer " . $rental["computer"] .
        " | Hours: " . $rental["hours"] . " | Fee: P" . $rental["fee"] .
        " | " . $rental["status"] . "\n");
    }
    fclose($file);
}

// FUNCTION 4: VIEW SAVED RECORDS
function viewSavedRecords() {
    if (file_exists("rental_records.txt")) {
        echo file_get_contents("rental_records.txt");
    } else {
        echo "No saved records found.\n";
    }
}

// MAIN MENU
do {
    echo "\n===== COMPUTER RENTAL SYSTEM =====\n";
    echo "1. View Computers\n";
    echo "2. Start Rental\n";
    echo "3. View Rental Records\n";
    echo "4. Search Rental\n";
    echo "5. End Rental\n";
    echo "6. View Total Sales\n";
    echo "7. View Saved Records\n";
    echo "8. Exit\n";
    echo "Enter choice: ";

    $input = trim(fgets(STDIN));
    $choice = is_numeric($input) ? intval($input) : 0;

    if ($choice == 1) {
        displayComputers($computers);
    }
    elseif ($choice == 2) {
        displayComputers($computers);
        echo "Enter computer number: ";
        $num = trim(fgets(STDIN));

        if (!is_numeric($num) || intval($num) != $num ||
            intval($num) < 1 || intval($num) > count($computers)) {
            echo "Invalid computer number!\n";
        } else {
            $num = intval($num);
            $found = false;

            foreach ($computers as $i => $computer) {
                if ($computer["number"] == $num) {
                    $found = true;

                    if ($computer["status"] == "Available") {
                        echo "Customer name: ";
                        $name = trim(fgets(STDIN));

                        echo "Rental hours: ";
                        $hours = trim(fgets(STDIN));

                        if ($name == "" || !is_numeric($hours) ||
                            intval($hours) != $hours || intval($hours) <= 0) {
                            echo "Invalid input!\n";
                        } else {
                            $hours = intval($hours);
                            $fee = calculateFee($hours);

                            $rentals[] = [
                                "name" => $name,
                                "computer" => $num,
                                "hours" => $hours,
                                "fee" => $fee,
                                "status" => "Active"
                            ];

                            $computers[$i]["status"] = "Occupied";
                            saveRecords($rentals);

                            echo "Rental started successfully!\n";
                            echo "Rental Fee: P$fee\n";
                        }
                    } else {
                        echo "Computer is occupied!\n";
                    }
                    break;
                }
            }
        }
    }
    elseif ($choice == 3) {
        if (count($rentals) == 0) {
            echo "No rental records found.\n";
        } else {
            foreach ($rentals as $rental) {
                echo "\nCustomer: " . $rental["name"];
                echo "\nComputer: " . $rental["computer"];
                echo "\nHours: " . $rental["hours"];
                echo "\nFee: P" . $rental["fee"];
                echo "\nStatus: " . $rental["status"] . "\n";
            }
        }
    }
    elseif ($choice == 4) {
        echo "Enter customer name: ";
        $search = strtolower(trim(fgets(STDIN)));
        $found = false;

        foreach ($rentals as $rental) {
            if (strtolower($rental["name"]) == $search) {
                echo "Customer: " . $rental["name"] . "\n";
                echo "Computer: " . $rental["computer"] . "\n";
                echo "Fee: P" . $rental["fee"] . "\n";
                echo "Status: " . $rental["status"] . "\n";
                $found = true;
            }
        }
        if (!$found) echo "Record not found!\n";
    }
    elseif ($choice == 5) {
        echo "Enter computer number: ";
        $num = trim(fgets(STDIN));

        if (!is_numeric($num) || intval($num) != $num ||
            intval($num) < 1 || intval($num) > count($computers)) {
            echo "Invalid computer number!\n";
        } else {
            $num = intval($num);
            $found = false;

            foreach ($rentals as $i => $rental) {
                if ($rental["computer"] == $num && $rental["status"] == "Active") {
                    $rentals[$i]["status"] = "Completed";
                    $totalSales += $rental["fee"];
                    $found = true;

                    foreach ($computers as $j => $computer) {
                        if ($computer["number"] == $num) {
                            $computers[$j]["status"] = "Available";
                        }
                    }

                    saveRecords($rentals);
                    echo "Rental completed!\n";
                    echo "Payment: P" . $rental["fee"] . "\n";
                    break;
                }
            }
            if (!$found) echo "No active rental found!\n";
        }
    }
    elseif ($choice == 6) {
        echo "Total Sales: P$totalSales\n";
    }
    elseif ($choice == 7) {
        viewSavedRecords();
    }
    elseif ($choice == 8) {
        echo "Thank you for using the system!\n";
    }
    else {
        echo "Invalid choice! Enter 1-8.\n";
    }

} while ($choice != 8);

?>

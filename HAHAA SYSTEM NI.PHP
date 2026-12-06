
<?php

// ==========================================
// COMPUTER RENTAL SESSION TRACKER SYSTEM
// ==========================================

// CONSTANT
const PRICE_PER_HOUR = 20;

// COMPUTER ARRAY
$computers = [
    ["number" => 1, "status" => "Available"],
    ["number" => 2, "status" => "Available"],
    ["number" => 3, "status" => "Available"],
    ["number" => 4, "status" => "Available"],
    ["number" => 5, "status" => "Available"]
];

// RENTAL ARRAY
$rentals = [];

// TOTAL SALES
$totalSales = 0;


// ==========================================
// FUNCTION 1: DISPLAY COMPUTERS
// ==========================================

function displayComputers($computers) {

    echo "\n========== COMPUTER LIST ==========\n";

    foreach ($computers as $computer) {

        echo "Computer " . $computer["number"];
        echo " - " . $computer["status"] . "\n";

    }
}


// ==========================================
// FUNCTION 2: CALCULATE RENTAL FEE
// ==========================================

function calculateFee($hours) {

    $fee = $hours * PRICE_PER_HOUR;

    return $fee;
}


// ==========================================
// FUNCTION 3: SAVE RENTAL RECORDS TO TEXT FILE
// ==========================================

function saveRentalRecords($rentals) {

    $file = fopen("rental_records.txt", "w");

    if ($file == false) {

        return false;

    }

    fwrite($file, "COMPUTER RENTAL RECORDS\n");
    fwrite($file, "================================\n");

    foreach ($rentals as $rental) {

        fwrite($file, "Customer: " . $rental["name"] . "\n");
        fwrite($file, "Computer: " . $rental["computer"] . "\n");
        fwrite($file, "Hours: " . $rental["hours"] . "\n");
        fwrite($file, "Fee: P" . $rental["fee"] . "\n");
        fwrite($file, "Status: " . $rental["status"] . "\n");
        fwrite($file, "--------------------------------\n");

    }

    fclose($file);

    return true;
}


// ==========================================
// FUNCTION 4: READ SAVED RENTAL RECORDS
// ==========================================

function viewSavedRecords() {

    echo "\n========== SAVED RENTAL RECORDS ==========\n";

    if (file_exists("rental_records.txt")) {

        $file = file_get_contents("rental_records.txt");

        echo $file;

    } else {

        echo "No saved rental records found.\n";

    }
}


// ==========================================
// MAIN MENU
// ==========================================

do {

    echo "\n====================================\n";
    echo "   COMPUTER RENTAL SESSION TRACKER\n";
    echo "====================================\n";

    echo "Rental Price: P" . PRICE_PER_HOUR . " per hour\n\n";

    echo "1. View Computers\n";
    echo "2. Start Rental Session\n";
    echo "3. View Rental Records\n";
    echo "4. Search Rental Record\n";
    echo "5. End Rental Session\n";
    echo "6. View Total Sales\n";
    echo "7. View Saved Records\n";
    echo "8. Exit\n";

    echo "\nEnter your choice: ";
    $choiceInput = trim(fgets(STDIN));

    // INPUT VALIDATION FOR MENU
    if (is_numeric($choiceInput)) {

        $choice = intval($choiceInput);

    } else {

        $choice = 0;

    }


    // ======================================
    // OPTION 1: VIEW COMPUTERS
    // ======================================

    if ($choice == 1) {

        displayComputers($computers);

    }


    // ======================================
    // OPTION 2: START RENTAL SESSION
    // ======================================

    elseif ($choice == 2) {

        echo "\n========== START RENTAL ==========\n";

        displayComputers($computers);

        echo "\nEnter computer number: ";
        $computerInput = trim(fgets(STDIN));

        if (!is_numeric($computerInput) ||
            intval($computerInput) < 1 ||
            intval($computerInput) > count($computers)) {

            echo "Invalid computer number!\n";

        } else {

            $computerNumber = intval($computerInput);
            $found = false;

            foreach ($computers as $index => $computer) {

                if ($computer["number"] == $computerNumber) {

                    $found = true;

                    if ($computer["status"] == "Available") {

                        echo "Enter customer name: ";
                        $customerName = trim(fgets(STDIN));

                        if ($customerName == "") {

                            echo "Customer name cannot be empty!\n";

                        } else {

                            echo "Enter rental hours: ";
                            $hoursInput = trim(fgets(STDIN));

                            if (!is_numeric($hoursInput) ||
                                intval($hoursInput) <= 0 ||
                                intval($hoursInput) != $hoursInput) {

                                echo "Invalid rental hours!\n";

                            } else {

                                $hours = intval($hoursInput);

                                $fee = calculateFee($hours);

                                // ADD RENTAL RECORD
                                $rentals[] = [
                                    "name" => $customerName,
                                    "computer" => $computerNumber,
                                    "hours" => $hours,
                                    "fee" => $fee,
                                    "status" => "Active"
                                ];

                                // UPDATE COMPUTER STATUS
                                $computers[$index]["status"] = "Occupied";

                                // SAVE RECORDS
                                saveRentalRecords($rentals);

                                echo "\nRental started successfully!\n";
                                echo "Customer: " . $customerName . "\n";
                                echo "Computer: " . $computerNumber . "\n";
                                echo "Hours: " . $hours . "\n";
                                echo "Rental Fee: P" . $fee . "\n";

                            }

                        }

                    } else {

                        echo "Computer is already occupied!\n";

                    }

                    break;

                }

            }

            if ($found == false) {

                echo "Computer not found!\n";

            }

        }

    }


    // ======================================
    // OPTION 3: VIEW RENTAL RECORDS
    // ======================================

    elseif ($choice == 3) {

        echo "\n========== RENTAL RECORDS ==========\n";

        if (count($rentals) == 0) {

            echo "No rental records found.\n";

        } else {

            foreach ($rentals as $rental) {

                echo "\nCustomer: " . $rental["name"] . "\n";
                echo "Computer: " . $rental["computer"] . "\n";
                echo "Hours: " . $rental["hours"] . "\n";
                echo "Fee: P" . $rental["fee"] . "\n";
                echo "Status: " . $rental["status"] . "\n";

            }

        }

    }


    // ======================================
    // OPTION 4: SEARCH RENTAL RECORD
    // ======================================

    elseif ($choice == 4) {

        echo "\n========== SEARCH RENTAL ==========\n";

        echo "Enter customer name: ";
        $searchName = trim(fgets(STDIN));

        $found = false;

        foreach ($rentals as $rental) {

            if (strtolower($rental["name"]) == strtolower($searchName)) {

                echo "\nRental record found!\n";
                echo "Customer: " . $rental["name"] . "\n";
                echo "Computer: " . $rental["computer"] . "\n";
                echo "Hours: " . $rental["hours"] . "\n";
                echo "Fee: P" . $rental["fee"] . "\n";
                echo "Status: " . $rental["status"] . "\n";

                $found = true;

            }

        }

        if ($found == false) {

            echo "Customer record not found!\n";

        }

    }


    // ======================================
    // OPTION 5: END RENTAL SESSION
    // ======================================

    elseif ($choice == 5) {

        echo "\n========== END RENTAL ==========\n";

        echo "Enter computer number: ";
        $computerInput = trim(fgets(STDIN));

        if (!is_numeric($computerInput) ||
            intval($computerInput) < 1 ||
            intval($computerInput) > count($computers)) {

            echo "Invalid computer number!\n";

        } else {

            $computerNumber = intval($computerInput);
            $found = false;

            foreach ($rentals as $index => $rental) {

                if ($rental["computer"] == $computerNumber &&
                    $rental["status"] == "Active") {

                    $found = true;

                    // UPDATE RENTAL STATUS
                    $rentals[$index]["status"] = "Completed";

                    // ADD TO TOTAL SALES
                    $totalSales = $totalSales + $rental["fee"];

                    // MAKE COMPUTER AVAILABLE AGAIN
                    foreach ($computers as $computerIndex => $computer) {

                        if ($computer["number"] == $computerNumber) {

                            $computers[$computerIndex]["status"] = "Available";

                        }

                    }

                    // UPDATE TEXT FILE
                    saveRentalRecords($rentals);

                    echo "\nRental ended successfully!\n";
                    echo "Customer: " . $rental["name"] . "\n";
                    echo "Total Payment: P" . $rental["fee"] . "\n";

                    break;

                }

            }

            if ($found == false) {

                echo "No active rental session found!\n";

            }

        }

    }


    // ======================================
    // OPTION 6: VIEW TOTAL SALES
    // ======================================

    elseif ($choice == 6) {

        echo "\n========== TOTAL SALES ==========\n";

        echo "Total Sales: P" . $totalSales . "\n";

    }


    // ======================================
    // OPTION 7: VIEW SAVED RECORDS
    // ======================================

    elseif ($choice == 7) {

        viewSavedRecords();

    }


    // ======================================
    // OPTION 8: EXIT
    // ======================================

    elseif ($choice == 8) {

        echo "\nThank you for using the system!\n";

    }


    // ======================================
    // INVALID MENU CHOICE
    // ======================================

    else {

        echo "\nInvalid choice! Please enter 1-8.\n";

    }


} while ($choice != 8);

?>

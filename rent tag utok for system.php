
<?php

// COMPUTER RENTAL SESSION TRACKER SYSTEM

// Rental price per hour
$pricePerHour = 20;

// Computer records
$computers = [
    ["number" => 1, "status" => "Available"],
    ["number" => 2, "status" => "Available"],
    ["number" => 3, "status" => "Available"],
    ["number" => 4, "status" => "Available"],
    ["number" => 5, "status" => "Available"]
];

// Rental records
$rentals = [];

// Total sales
$totalSales = 0;


// FUNCTION: Display computers
function displayComputers($computers) {

    echo "\n===== COMPUTER LIST =====\n";

    foreach ($computers as $computer) {

        echo "Computer " . $computer["number"];
        echo " - " . $computer["status"] . "\n";

    }
}


// FUNCTION: Calculate rental fee
function calculateFee($hours, $pricePerHour) {

    $fee = $hours * $pricePerHour;

    return $fee;
}


// MAIN MENU
do {

    echo "\n====================================\n";
    echo "   COMPUTER RENTAL SESSION TRACKER\n";
    echo "====================================\n";

    echo "1. View Computers\n";
    echo "2. Start Rental Session\n";
    echo "3. View Rental Records\n";
    echo "4. Search Rental Record\n";
    echo "5. End Rental Session\n";
    echo "6. View Total Sales\n";
    echo "7. Exit\n";

    echo "Enter your choice: ";
    $choice = trim(fgets(STDIN));


    // OPTION 1: VIEW COMPUTERS
    if ($choice == 1) {

        displayComputers($computers);

    }


    // OPTION 2: START RENTAL SESSION
    elseif ($choice == 2) {

        echo "\n===== START RENTAL SESSION =====\n";

        displayComputers($computers);

        echo "Enter computer number: ";
        $computerNumber = intval(trim(fgets(STDIN)));

        $found = false;

        foreach ($computers as $index => $computer) {

            if ($computer["number"] == $computerNumber) {

                $found = true;

                if ($computer["status"] == "Available") {

                    echo "Enter customer name: ";
                    $customerName = trim(fgets(STDIN));

                    echo "Enter rental hours: ";
                    $hours = intval(trim(fgets(STDIN)));

                    if ($hours > 0 && $customerName != "") {

                        $fee = calculateFee($hours, $pricePerHour);

                        $rentals[] = [
                            "name" => $customerName,
                            "computer" => $computerNumber,
                            "hours" => $hours,
                            "fee" => $fee,
                            "status" => "Active"
                        ];

                        $computers[$index]["status"] = "Occupied";

                        echo "\nRental session started successfully!\n";
                        echo "Customer: $customerName\n";
                        echo "Computer: $computerNumber\n";
                        echo "Rental Hours: $hours\n";
                        echo "Rental Fee: P$fee\n";

                    } else {

                        echo "Invalid customer name or rental hours!\n";

                    }

                } else {

                    echo "Computer is currently occupied!\n";

                }

                break;

            }

        }

        if ($found == false) {

            echo "Computer number not found!\n";

        }

    }


    // OPTION 3: VIEW RENTAL RECORDS
    elseif ($choice == 3) {

        echo "\n===== RENTAL RECORDS =====\n";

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


    // OPTION 4: SEARCH RENTAL RECORD
    elseif ($choice == 4) {

        echo "\n===== SEARCH RENTAL RECORD =====\n";

        echo "Enter customer name: ";
        $searchName = trim(fgets(STDIN));

        $found = false;

        foreach ($rentals as $rental) {

            if (strtolower($rental["name"]) == strtolower($searchName)) {

                echo "\nRental Record Found!\n";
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


    // OPTION 5: END RENTAL SESSION
    elseif ($choice == 5) {

        echo "\n===== END RENTAL SESSION =====\n";

        echo "Enter computer number: ";
        $computerNumber = intval(trim(fgets(STDIN)));

        $found = false;

        foreach ($rentals as $index => $rental) {

            if ($rental["computer"] == $computerNumber &&
                $rental["status"] == "Active") {

                $found = true;

                $rentals[$index]["status"] = "Completed";

                $totalSales = $totalSales + $rental["fee"];

                foreach ($computers as $computerIndex => $computer) {

                    if ($computer["number"] == $computerNumber) {

                        $computers[$computerIndex]["status"] = "Available";

                    }

                }

                echo "Rental session ended successfully!\n";
                echo "Customer: " . $rental["name"] . "\n";
                echo "Total Payment: P" . $rental["fee"] . "\n";

                break;

            }

        }

        if ($found == false) {

            echo "No active rental session found for that computer!\n";

        }

    }


    // OPTION 6: VIEW TOTAL SALES
    elseif ($choice == 6) {

        echo "\n===== TOTAL SALES =====\n";

        echo "Total Sales: P$totalSales\n";

    }


    // OPTION 7: EXIT
    elseif ($choice == 7) {

        echo "\nThank you for using the system!\n";

    }


    // INVALID OPTION
    else {

        echo "\nInvalid choice! Please try again.\n";

    }


} while ($choice != 7);

?>

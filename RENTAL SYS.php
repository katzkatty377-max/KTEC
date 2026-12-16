<?php

// COMPUTER RENTAL SESSION TRACKER SYSTEM

// CONSTANT
const RATE_PER_HOUR = 20;


// ARRAY: 5 COMPUTERS
$computers = [
    1 => "Available",
    2 => "Available",
    3 => "Available",
    4 => "Available",
    5 => "Available",
];

// FUNCTION 1: DISPLAY COMPUTERS STATUS
function showComputers($computers) {
    echo "\nCOMPUTER STATUS\n";

    foreach ($computers as $number => $status) {
        echo "Computer $number: $status\n";
    }
}

// FUNCTION 2: VALIDATE NUMBER INPUT
function getValidNumber($message, $min, $max) {
    do {
        echo $message;
        $number = trim(fgets(STDIN));

        if (!is_numeric($number) || $number < $min || $number > $max) {
            echo "over na wala na jaon sa choices, pagpili utro!.\n";
        } else {
            return (int)$number;
        }
    } while (true);
}

// FUNCTION 3: CALCULATE RENTAL FEE
function calculateTotal($hours) {
    return $hours * RATE_PER_HOUR;
}

// FUNCTION 4: SAVE RENTAL RECORD
function saveRecord($record){
    $file = "RENTAL_RECORDS.txt";

// FILE_APPEND
if (!file_exists($file) || fileSize($file) == 0) {
    $record = "===================================\n"
            . "      COMPUTER RENTAL RECORDS\n"
            . "===================================\n"
            . $record;
    }
    if (file_put_contents($file, $record, FILE_APPEND) === false) {
        echo "Unable to save record.\n";
    } else {
        echo "Record save successfully!.\n";
    }
}
// MAIN PROGRAM OUTPUT
echo "=====================================\n";
echo "        RENTAL YOUR COMPUTER\n";
echo "=====================================\n";
echo "Welcome to the rental computer system!\n";
echo "-------------------------------------\n";
echo "Price per hour: PHP " . RATE_PER_HOUR . "\n";

do {
    showComputers($computers);

        // Kuhaon ang Information sa Customer if AVAILABLE ang Computer
 $choice = getValidNumber("\nSelect computer (1-5): ", 1, 5);

 if ($computers[$choice] == "Occupied") {
    echo "Sorry! This computer is occupied.\n";
 } else {
  // Rental process
 do {
    echo "Enter customer name: ";
    $name = trim(fgets(STDIN));

    if ($name == "" || !preg_match("/^[a-zA-Z ]+$/", $name)) {
        echo "Name cannot be empty or numbers.\n";
    }
 }while ($name == "" || !preg_match("/^[a-zA-Z ]+$/", $name));

 $name = ucwords(strtolower($name));
//Rental hours input
 $hours = getValidNumber("Enter rental hours (1-12): ", 1, 12);

 //Calculate total rental fee
 $total = calculateTotal($hours);

 //Mark the computer as occupied
 $computers[$choice] = "Occupied";

 //Display rental reciept
 echo "\n-------- RENTAL RECIEPT ---------\n";
 echo "Costumer: $name\n";
 echo "Computer: $choice\n";
 echo "Hours: $hours\n";
 echo "Rate per hour: PHP " . RATE_PER_HOUR . "\n";
 echo "Total: PHP " . number_format($total, 2) . "\n";
 echo "Status: Occupied\n";

 //Prepare record for saving
 $record = "Costumer: $name\n";
 $record .= "Computer: $choice\n";
 $record .= "Hours: $hours\n";
 $record .= "Fee: PHP " . number_format($total, 2) . "\n";
 $record .= "----------------------------\n";

 saveRecord($record);
 }
   do{
   echo "\nRent another computer? (Yes/No): ";
   $again = strtoupper(trim(fgets(STDIN)));

   if ($again != "YES" && $again != "NO") {
    echo "Invalid input! please enter Yes or No.\n";
   }

}while ($again != "YES" && $again != "NO");

}while ($again == "YES");
echo "\nThank you for using our system!\n"
?>
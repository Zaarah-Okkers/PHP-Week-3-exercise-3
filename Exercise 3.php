<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercise 3: Operators and Conditional Logic</title>
</head>
<body>
    <?php

    echo "<h2>Task 1: Simple Budget Calculator</h2>";

    $totalBudget   = 5000;   // Total budget in Rand
    $groceries     = 1200;
    $transport     = 800;
    $entertainment = 450;

    $remainingBalance = $totalBudget - ($groceries + $transport + $entertainment);

    echo "Total Budget: R" . number_format($totalBudget, 2) . "<br>";
    echo "Groceries: R" . number_format($groceries, 2) . "<br>";
    echo "Transport: R" . number_format($transport, 2) . "<br>";
    echo "Entertainment: R" . number_format($entertainment, 2) . "<br>";
    echo "Remaining Balance: R" . number_format($remainingBalance, 2) . "<br>";


    echo "<h2>Task 2: Age Category Check</h2>";

    $age = 24; // Change this value to test different categories

    if ($age < 12) {
        $category = "Child";
    } elseif ($age >= 13 && $age <= 17) {
        $category = "Teen";
    } elseif ($age >= 18 && $age <= 64) {
        $category = "Adult";
    } else {
        $category = "Senior";
    }

    echo "Age: $age<br>";
    echo "Category: $category<br>";


    echo "<h2>Task 3: Simple Interest Calculator</h2>";

    $principal = 10000;
    $rate      = 5;
    $time      = 3;

    // Simple Interest formula: SI = (P * R * T) / 100
    $interest    = ($principal * $rate * $time) / 100;
    $totalAmount = $principal + $interest;

    echo "Principal: R" . number_format($principal, 2) . "<br>";
    echo "Rate: {$rate}%<br>";
    echo "Time: {$time} years<br>";
    echo "Interest: R" . number_format($interest, 2) . "<br>";
    echo "Total Amount: R" . number_format($totalAmount, 2) . "<br>";


    echo "<h2>Task 4: Logical Operator Practice</h2>";

    $userAge           = 22;   // Change this value to test
    $isRegisteredVoter = true; // Change this value to test

    if ($userAge >= 18 && $userAge <= 35 && $isRegisteredVoter) {
        $voteMessage = "Eligible to vote.";
    } else {
        $voteMessage = "Not eligible to vote.";
    }

    echo "Age: $userAge<br>";
    echo "Registered to vote: " . ($isRegisteredVoter ? "Yes" : "No") . "<br>";
    echo "Result: $voteMessage<br>";


    echo "<h2>Task 5: Dynamic Discount</h2>";

    $purchaseAmount = 650; // Change this value to test different discount tiers

    if ($purchaseAmount > 1000) {
        $discountRate = 0.10;
    } elseif ($purchaseAmount >= 500 && $purchaseAmount <= 999) {
        $discountRate = 0.05;
    } elseif ($purchaseAmount >= 250 && $purchaseAmount <= 499) {
        $discountRate = 0.02;
    } else {
        $discountRate = 0;
    }

    $discountAmount = $purchaseAmount * $discountRate;
    $finalAmount     = $purchaseAmount - $discountAmount;

    echo "Purchase Amount: R" . number_format($purchaseAmount, 2) . "<br>";
    echo "Discount Rate: " . ($discountRate * 100) . "%<br>";
    echo "Discount Amount: R" . number_format($discountAmount, 2) . "<br>";
    echo "Final Amount: R" . number_format($finalAmount, 2) . "<br>";

    ?>
</body>
</html>
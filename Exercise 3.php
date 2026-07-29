<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    


echo "=================================================\n";
echo "Task 1: Simple Budget Calculator\n";
echo "=================================================\n";

$totalBudget   = 5000;   // Total budget in Rand
$groceries     = 1200;
$transport     = 800;
$entertainment = 450;

$remainingBalance = $totalBudget - ($groceries + $transport + $entertainment);

echo "Total Budget: R" . number_format($totalBudget, 2) . "\n";
echo "Groceries: R" . number_format($groceries, 2) . "\n";
echo "Transport: R" . number_format($transport, 2) . "\n";
echo "Entertainment: R" . number_format($entertainment, 2) . "\n";
echo "Remaining Balance: R" . number_format($remainingBalance, 2) . "\n";


echo "\n=================================================\n";
echo "Task 2: Age Category Check\n";
echo "=================================================\n";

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

echo "Age: $age\n";
echo "Category: $category\n";


echo "\n=================================================\n";
echo "Task 3: Simple Interest Calculator\n";
echo "=================================================\n";

$principal = 10000; // R10,000
$rate      = 5;      // 5%
$time      = 3;      // 3 years

// Simple Interest formula: SI = (P * R * T) / 100
$interest = ($principal * $rate * $time) / 100;
$totalAmount = $principal + $interest;

echo "Principal: R" . number_format($principal, 2) . "\n";
echo "Rate: {$rate}%\n";
echo "Time: {$time} years\n";
echo "Interest: R" . number_format($interest, 2) . "\n";
echo "Total Amount: R" . number_format($totalAmount, 2) . "\n";


echo "\n=================================================\n";
echo "Task 4: Logical Operator Practice\n";
echo "=================================================\n";

$userAge          = 22;   // Change this value to test
$isRegisteredVoter = true; // Change this value to test

if ($userAge >= 18 && $userAge <= 35 && $isRegisteredVoter) {
    $voteMessage = "Eligible to vote.";
} else {
    $voteMessage = "Not eligible to vote.";
}

echo "Age: $userAge\n";
echo "Registered to vote: " . ($isRegisteredVoter ? "Yes" : "No") . "\n";
echo "Result: $voteMessage\n";


echo "\n=================================================\n";
echo "Task 5: Dynamic Discount\n";
echo "=================================================\n";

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
$finalAmount    = $purchaseAmount - $discountAmount;

echo "Purchase Amount: R" . number_format($purchaseAmount, 2) . "\n";
echo "Discount Rate: " . ($discountRate * 100) . "%\n";
echo "Discount Amount: R" . number_format($discountAmount, 2) . "\n";
echo "Final Amount: R" . number_format($finalAmount, 2) . "\n";?>
</body>
</html>
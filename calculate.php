<?php
$salary = $_POST['salary'];
$bonus = $_POST['bonus'];
$dependents = $_POST['dependents'];

// Calculate assessable income
$dependent_cost = 1500; // cost per dependent
$assessable = max(0, $salary + $bonus - ($dependents * $dependent_cost));

// Determine super rate
if($assessable <= 45000) $rate = 0.11;
elseif($assessable <= 120000) $rate = 0.12;
else $rate = 0.13;

// Super contribution with cap
$super_cap = 30000;
$super = min($assessable * $rate, $super_cap);

// Net income
$net_income = $assessable - $super;

// Output base details
echo "<h1>Super Contribution Details</h1>";
echo "<p>Base Salary: $".number_format($salary,2)."</p>";
echo "<p>Bonus: $".number_format($bonus,2)."</p>";
echo "<p>Dependents: $dependents</p>";
echo "<p>Date: ".date('d-m-Y')."</p>";

// 5-year projection
$growth_rate = 0.03;
echo "<table border='1'>";
echo "<tr><th>Year</th><th>Assessable Income</th><th>Super Contribution</th><th>Net Income</th></tr>";

for($year=1; $year<=5; $year++){
    echo "<tr>";
    echo "<td>$year</td>";
    echo "<td>$".number_format($assessable,2)."</td>";
    echo "<td>$".number_format($super,2)."</td>";
    echo "<td>$".number_format($net_income,2)."</td>";
    echo "</tr>";

    // Next year calculation
    $assessable *= (1 + $growth_rate);
    $super = min($assessable * $rate, $super_cap);
    $net_income = $assessable - $super;
}
echo "</table>";

echo "<br><a href='index.php'>Back</a>";
?>
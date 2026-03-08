<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Australian Super Contribution Estimator</title>
    <link rel="stylesheet" href="style.css">
    <script src="script.js" defer></script>
</head>
<body>
    <h1>Australian Super Contribution Estimator</h1>
    <form id="superForm" action="calculate.php" method="POST">
        <label>Base Annual Salary (AUD):</label>
        <input type="number" name="salary" id="salary" required><br><br>

        <label>Annual Bonus (AUD):</label>
        <input type="number" name="bonus" id="bonus" required><br><br>

        <label>Number of Dependents:</label>
        <input type="number" name="dependents" id="dependents" required><br><br>

        <input type="submit" value="Calculate">
        <p id="error" style="color:red;"></p>
    </form>
</body>
</html>
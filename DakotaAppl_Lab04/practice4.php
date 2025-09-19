<?php
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["size"])) {
    $size = intval($_POST["size"]);
    if ($size > 0) {
        echo "<h2>Multiplication Table ($size x $size)</h2>";
        echo "<table border='1' cellpadding='5' style='border-collapse: collapse;'>";
        // Header row
        echo "<tr><th></th>";
        for ($col = 1; $col <= $size; $col++) {
            echo "<th>" . $col . "</th>";
        }
        echo "</tr>";
        // Table rows
        for ($row = 1; $row <= $size; $row++) {
            echo "<tr>";
            echo "<th>" . $row . "</th>";
            for ($col = 1; $col <= $size; $col++) {
                echo "<td>" . ($row * $col) . "</td>";
            }
            echo "</tr>";
        }
        echo "</table>";
    } else {
        echo "<p>Please enter a positive integer.</p>";
    }
}
?>

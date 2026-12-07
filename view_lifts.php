<?php

require_once __DIR__ . '/db_connect.php';

$sql = "SELECT origin, destination, departure_datetime, available_seats
        FROM lifts
        ORDER BY departure_datetime";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CampusLift | Lifts</title>
    <style>
    table {
        border-collapse: collapse;
    }

    th, td {
        padding: 10px 14px;
        text-align: left;
        border-bottom: 1px solid #d1dae2;
    }

    th {
        background-color: #eef2f5;
    }
</style>
</head>
<body>
    <h1>CampusLift - Lifts</h1>

    <table>
        <thead>
            <tr>
                <th scope="col">Origin</th>
                <th scope="col">Destination</th>
                <th scope="col">Departure</th>
                <th scope="col">Seats available</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($lift = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?= htmlspecialchars($lift['origin'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($lift['destination'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($lift['departure_datetime'], ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= (int) $lift['available_seats'] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
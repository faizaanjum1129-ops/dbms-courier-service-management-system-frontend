<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Shipment - DHL Courier Service</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h1>DHL Courier Service</h1>
        <p>Courier Service Management System</p>
    </header>

    <div class="container">
        <aside class="sidebar">
            <h2>Menu</h2>
            <a href="index.php">Home</a>
            <a href="insert.php">Insert</a>
            <a href="view.php">View</a>
            <a href="search.php">Search</a>
            <a href="payment-slip.php">Payment Slip</a>
        </aside>

        <main>
            <h2>Shipment Records</h2>

            <?php
            $servername = "localhost";
            $username = "root";
            $password = "";
            $dbname = "db_csms";

            $conn = mysqli_connect($servername, $username, $password, $dbname);
            if (!$conn) {
                die("Connection failed: " . mysqli_connect_error());
            }

            $sql = "SELECT * FROM shipment";
            $result = mysqli_query($conn, $sql);

            if (mysqli_num_rows($result) > 0) {
                echo "<table border='1' cellpadding='8' cellspacing='0' width='100%'>
                        <tr>
                            <th>Shipment ID</th>
                            <th>Tracking Number</th>
                            <th>Sender ID</th>
                            <th>Receiver ID</th>
                            <th>Origin</th>
                            <th>Destination</th>
                            <th>Shipment Date</th>
                            <th>Shipping Fee (Tk.)</th>
                            <th>Status</th>
                            <th>Employee ID</th>
                        </tr>";
                while ($row = mysqli_fetch_assoc($result)) {
                    echo "<tr>
                            <td>" . $row["shipment_id"] . "</td>
                            <td>" . $row["tracking_number"] . "</td>
                            <td>" . $row["sender_id"] . "</td>
                            <td>" . $row["receiver_id"] . "</td>
                            <td>" . $row["origin"] . "</td>
                            <td>" . $row["destination"] . "</td>
                            <td>" . $row["shipment_date"] . "</td>
                            <td>" . $row["shipping_fee"] . "</td>
                            <td>" . $row["shipment_status"] . "</td>
                            <td>" . $row["shipment_employee"] . "</td>
                          </tr>";
                }
                echo "</table>";
            } else {
                echo "0 results";
            }

            mysqli_close($conn);
            ?>

            <br><br>
            <div style="text-align: center;">
                <button type="button" onclick="location.href='view.php'">Back</button>
            </div>
        </main>
    </div>

    <footer>
        <p>Developed by: Faiza Anjum Ritu</p>
        <p>ID: 25203175 | Section: B</p>
        <p>Department of CSE | IUBAT</p>
    </footer>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View - DHL Courier Service</title>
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
            <h2>View Records</h2>
            <p>Select a category to view stored records.</p>

            <div class="insert-options">

                <a href="view_customer.php" class="insert-card">
                    <h3>Customer</h3>
                    <p>View all customer records</p>
                </a>

                <a href="view_employee.php" class="insert-card">
                    <h3>Employee</h3>
                    <p>View all employee records</p>
                </a>

                <a href="view_shipment.php" class="insert-card">
                    <h3>Shipment</h3>
                    <p>View all shipment details</p>
                </a>

                <a href="view_shipment_item.php" class="insert-card">
                    <h3>Shipment Item</h3>
                    <p>View all shipment items</p>
                </a>

                <a href="view_payment.php" class="insert-card">
                    <h3>Payment</h3>
                    <p>View all payment records</p>
                </a>

                <a href="view_delivery.php" class="insert-card">
                    <h3>Delivery</h3>
                    <p>View all delivery details</p>
                </a>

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
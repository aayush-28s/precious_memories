<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        /* Reset margins and paddings */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        /* Body and layout */
        body {
            display: flex;
            min-height: 100vh;
            background-color: #f4f6f9;
        }

        /* Sidebar styles */
        .sidebar {
            width: 250px;
            background-color: #333;
            color: #fff;
            display: flex;
            flex-direction: column;
            padding-top: 20px;
            position: fixed;
            height: 100%;
        }

        .sidebar h2 {
            text-align: center;
            margin-bottom: 20px;
            font-size: 24px;
        }

        .sidebar a {
            color: #ddd;
            padding: 15px 20px;
            text-decoration: none;
            display: block;
            font-size: 18px;
        }

        .sidebar a:hover {
            background-color: #555;
        }

        /* Header styles */
        .header {
            background-color: #0056ff;
            color: white;
            padding: 15px 20px;
            position: fixed;
            left: 250px;
            width: calc(100% - 250px);
            top: 0;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .header h1 {
            font-size: 24px;
        }

        /* Main content styles */
        .main-content {
            margin-left: 250px;
            padding: 80px 20px 20px;
            width: calc(100% - 250px);
        }

        /* Dashboard card styles */
        .dashboard-cards {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }

        .card {
            background-color: #fff;
            border-radius: 8px;
            padding: 20px;
            width: calc(33.33% - 20px);
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: #333;
        }

        .card p {
            font-size: 16px;
            color: #666;
        }

        /* Responsive adjustments */
        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .header {
                left: 200px;
                width: calc(100% - 200px);
            }

            .card {
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h2>Precious Memories</h2>
        <a href="#">Dashboard</a>
        <a href="#">Users</a>
        <a href="#">Settings</a>
        <a href="#">Reports</a>
        <a href="#">Logout</a>
    </div>

    <!-- Header -->
    <div class="header">
        <h1>Dashboard Overview</h1>
        <div class="profile">
            <span>Welcome, John</span>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="dashboard-cards">
            <div class="card">
                <h3>Total Users</h3>
                <p>1,234</p>
            </div>
            <div class="card">
                <h3>New Projects</h3>
                <p>56</p>
            </div>
            <div class="card">
                <h3>Revenue</h3>
                <p>$12,356</p>
            </div>
            <div class="card">
                <h3>Pending Tasks</h3>
                <p>15</p>
            </div>
            <div class="card">
                <h3>Messages</h3>
                <p>10</p>
            </div>
            <div class="card">
                <h3>Reports</h3>
                <p>15</p>
            </div>
        </div>
    </div>

</body>
</html>

<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<!-- Created by CodingLab |www.youtube.com/CodingLabYT-->
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="main.css" />
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="sidebar.css" />
    <!-- Boxicons CDN Link -->
    <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous" />
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DASHBOARD</title>
    <link rel="icon" type="image/png" href="logo.jpg">
    <style>
        h2 {
            font-size: 30px;
            color: black;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid black;
            padding: 8px;
        }
        th {
            background-color: #f2f2f2;
        }
        .logout-btn {
            display: inline-block;
            padding: 10px 20px;
            background-color: white; 
            color: blue;
            text-decoration: none;
            border-radius: 5px;
        }
        .logout-btn:hover {
            background-color: black; 
        }
    </style>
</head>
<title>Dashboard</title>
<body>
<main class="container-lg container-xl container-xxl">
    <ul class="topbar m-0 list-unstyled">
        <div class="topbarChild d-flex justify-content-between align-items-center">
            <li class="topBarLogo text-dark">
                <div class="logo-details d-flex align-items-center">
                    <i class="bx bx-menu rounded-circle" id="btn"></i>
                    <img class="ms-2 ms-sm-3 my-auto" src="logo.jpg" width="35" height="35" alt="hu-logo" />
                    <div class="logo_name text-dark ms-1 ms-sm-3">HORIZONS UNVEILED</div>
                    <div class="my-auto search-boxContainer d-none d-lg-block">
                        <input type="text" class="form-control search-box" type="search" placeholder="Search..." aria-label="Example text with button addon" aria-describedby="button-addon1" />
                    </div>
                </div>
            </li>
            <div class="d-flex align-items-center justify-content-end">
                <li>
                    <i class="bx bxs-message-dots fs-4 me-3 mt-1 m-0"></i>
                    <i class="bx bxs-bell fs-4 mt-1 m-0"></i>
                </li>
                <li>
                    <div class="nav-item dropdown my-auto ms-4">
                        <a id="dropdownmenu" class="nav-link dropdown-toggle d-flex align-items-center" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <h5 class="m-0 d-none d-sm-block"><?php echo $_SESSION['username']; ?></h5>
                            <img class="ms-0 ms-sm-3" src="./image/man.png" width="32" height="32" alt="profile-picture" />
                        </a>
                        <ul class="dropdown-menu border shadow dropdownContainer">
                            <li><a class="dropdown-item" href="#">Edit Profile</a></li>
                            <li><a class="dropdown-item" href="#">Settings</a></li>
                            <li><hr class="dropdown-divider" /></li>
                            <li>
                                <a class="dropdown-item" href="logout.php" class="logout-btn">Logout</a>
                            </li>
                        </ul>
                    </div>
                </li>
            </div>
        </div>
    </ul>
    <div class="px-0 d-xl-flex position-relative d-flex">
        <div class="sidebar close rounded shadow">
            <ul class="nav-list p-0 m-0">
                <li class="d-block d-lg-none">
                    <i class="bx bx-search"></i>
                    <input type="text" placeholder="Search..." />
                    <span class="tooltip">Search</span>
                </li>
                <li>
                    <a href="super_admin.php">
                        <i class="bx bx-grid-alt"></i>
                        <span class="links_name">Dashboard</span>
                    </a>
                    <span class="tooltip">Dashboard</span>
                </li>
                <li>
                    <a href="/themeColor/themeColor.html">
                        <i class="bx bx-palette"></i>
                        <span class="links_name">Leave Management</span>
                    </a>
                    <span class="tooltip">Leave Management</span>
                </li>
                <li>
                    <a href="index.html">
                        <i class="bx bx-log-in"></i>
                        <span class="links_name">Time & Attendance</span>
                    </a>
                    <span class="tooltip">Time & Attendance</span>
                </li>
                <li>
                    <a href="index.html">
                        <i class="bx bx-log-in"></i>
                        <span class="links_name">Claims & Reinburstment</span>
                    </a>
                    <span class="tooltip">Claims & Reinburstment</span>
                </li>
                <li>
                    <a href="index.html">
                        <i class="bx bx-log-in"></i>
                        <span class="links_name">Payroll</span>
                    </a>
                    <span class="tooltip">Payroll</span>
                </li>
                <li>
                    <a href="index.html">
                        <i class="bx bx-log-in"></i>
                        <span class="links_name">Compensation & Planning</span>
                    </a>
                    <span class="tooltip">Compensation & Planning</span>
                </li>
                <li>
                    <a href="index.html">
                        <i class="bx bx-log-in"></i>
                        <span class="links_name">HR Analytics</span>
                    </a>
                    <span class="tooltip">HR Analytics</span>
                </li>
                <li>
                    <a href="index.html">
                        <i class="bx bx-log-in"></i>
                        <span class="links_name">Core Human Capital</span>
                    </a>
                    <span class="tooltip">Core Human Capital</span>
                </li>
            </ul>
        </div>
        <section class="home-section mx-3 bg-light rounded shadow">
            <div class="text">
            <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Management</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Leave Management System</h1>
        <div class="leave-form">
            <h2>Submit Leave Request</h2>
            <form id="leaveForm" action="submit_leave.php" method="post">
                <label for="leaveType">Leave Type:</label>
                <select name="leaveType" id="leaveType" required>
                    <option value="Sick Leave">Sick Leave</option>
                    <option value="Casual Leave">Casual Leave</option>
                    <option value="Annual Leave">Annual Leave</option>
                </select>

                <label for="startDate">Start Date:</label>
                <input type="date" name="startDate" id="startDate" required>

                <label for="endDate">End Date:</label>
                <input type="date" name="endDate" id="endDate" required>

                <label for="reason">Reason:</label>
                <textarea name="reason" id="reason" rows="4" required></textarea>

                <button type="submit">Submit Request</button>
            </form>
        </div>
        <div class="leave-requests">
            <h2>Leave Requests</h2>
            <table>
                <thead>
                    <tr>
                        <th>Username</th>
                        <th>Leave Type</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Reason</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="leaveRequests">
                    <?php
                    // Fetch leave requests from the database
                    $conn = new mysqli("localhost", "root", "", "leave_management");
                    if ($conn->connect_error) {
                        die("Connection failed: " . $conn->connect_error);
                    }
                    $sql = "SELECT * FROM leave_requests";
                    $result = $conn->query($sql);
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>
                                <td>{$row['username']}</td>
                                <td>{$row['leaveType']}</td>
                                <td>{$row['startDate']}</td>
                                <td>{$row['endDate']}</td>
                                <td>{$row['reason']}</td>
                                <td>{$row['status']}</td>
                            </tr>";
                        }
                    }
                    $conn->close();
                    ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>
            </div>
        </section>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<script>
    let sidebar = document.querySelector(".sidebar");
    let closeBtn = document.querySelector("#btn");
    let searchBtn = document.querySelector(".bx-search");
    let arrow = document.querySelectorAll(".arrow");

    closeBtn.addEventListener("click", () => {
        sidebar.classList.toggle("open");
        menuBtnChange();
    });

    searchBtn.addEventListener("click", () => {
        sidebar.classList.toggle("open");
        menuBtnChange();
    });

    function menuBtnChange() {
        if (sidebar.classList.contains("open")) {
            closeBtn.classList.replace("bx-menu", "bx-menu-alt-right"); 
        } else {
            closeBtn.classList.replace("bx-menu-alt-right", "bx-menu"); 
        }
    }

    for (var i = 0; i < arrow.length; i++) {
        arrow[i].addEventListener("click", (e) => {
            let arrowParent = e.currentTarget.parentNode;
            console.log(arrowParent);
            arrowParent.classList.toggle("showMenu");
        });
    }

    let sidebarBtn = document.querySelector(".bx-menu");
    console.log(sidebarBtn);
    sidebarBtn.addEventListener("click", () => {
        sidebar.classList.toggle("close");
    });
</script>
</body>
</html>
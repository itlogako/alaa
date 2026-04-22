<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8" />
    <link rel="stylesheet" href="main.css" />
    <link rel="stylesheet" href="style.css" />
    <link rel="stylesheet" href="sidebar.css" />
    <link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous" />
    <title>Procurement System</title>
    <link rel="icon" type="image/png" href="logo.jpg">
    <style>
        /* Existing styles remain the same */
        h2 {
            font-size: 30px;
            color: black;
            text-align: center;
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
        .dashboard-container {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding: 20px;
        }
        .card {
            flex: 1 1 calc(33.333% - 20px); /* Three cards per row */
            background-color: #f5f5f5;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .card h3 {
            margin: 0;
            font-size: 24px;
            color: #333;
        }
        .card p {
            font-size: 18px;
            color: #666;
        }

        /* Updated Sidebar Navigation Link Styling */
        .nav-list li a {
            display: flex;
            align-items: center; /* Vertically align icon and text */
            justify-content: space-between; /* To push arrow to the right */
            text-decoration: none;
            color: #fff;
            padding: 8px 15px; /* Add some padding for better touch targets */
        }

        .nav-list li a i {
            margin-right: 10px; /* Space between icon and text */
            font-size: 20px; /* Adjust icon size if needed */
        }

        .nav-list li a span.links_name {
            flex-grow: 1; /* Allow text to take up available space */
        }

        /* Updated Sidebar Dropdown Styling */
        .nav-list .has-submenu .arrow {
            display: inline-block;
            margin-left: auto;
            transition: transform 0.3s;
            color: #fff;
        }

        .nav-list .has-submenu.show .arrow {
            transform: rotate(90deg);
        }

        .nav-list .submenu {
            display: none;
            padding-left: 20px;
            list-style: none;
        }

        .nav-list .has-submenu.show .submenu {
            display: block;
        }

        .nav-list .submenu li a {
            font-size: 14px;
            color: #fff;
            text-decoration: none;
            padding: 8px 0; /* Adjust padding for sub-menu items */
            display: block; /* Make the whole area clickable */
        }

        .nav-list .submenu li a:hover {
            color: #d1d1d1;
        }
    </style>
</head>
<body>
<main class="container-lg container-xl container-xxl">
    <ul class="topbar m-0 list-unstyled">
        <div class="topbarChild d-flex justify-content-between align-items-center">
            <li class="topBarLogo text-dark">
                <div class="logo-details d-flex align-items-center">
                    <i class="bx bx-menu rounded-circle" id="btn"></i>
                    <img class="ms-2 ms-sm-3 my-auto" src="logo.jpg" width="35" height="35" alt="logo" />
                    <div class="logo_name text-dark ms-1 ms-sm-3">Procurement System</div>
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
                <li>
                    <a href="index.php?page=dashboard">
                        <i class="bx bx-grid-alt"></i>
                        <span class="links_name">Dashboard</span>
                    </a>
                    <span class="tooltip">Dashboard</span>
                </li>
                <li class="has-submenu">
                    <a href="#">
                        <i class="bx bx-cart"></i>
                        <span class="links_name">Procurement</span>
                        <i class="bx bx-chevron-down arrow"></i>
                    </a>
                    <ul class="submenu">
                        <li><a href="index.php?page=create_requisition">Create Requisition</a></li>
                        <li><a href="index.php?page=view_my_requisitions">View My Requisitions</a></li>
                        <li><a href="index.php?page=view_approved_requisitions">View Approved Requisitions</a></li>
                        <li><a href="index.php?page=generate_purchase_order">Generate Purchase Order</a></li>
                        <li><a href="index.php?page=manage_purchase_orders">Manage Purchase Orders</a></li>
                    </ul>
                </li>
            </ul>
        </div>
        <section class="home-section mx-3 bg-light rounded shadow">
            <?php
            // Determine which page to load
            $page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

            // Sanitize the page value to prevent directory traversal
            $page = basename($page);

            // Include the appropriate file
            $file = $page . ".php";
            if (file_exists($file)) {
                include($file);
            } else {
                echo "<p>Page not found.</p>";
            }
            ?>
        </section>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<script>
    let sidebar = document.querySelector(".sidebar");
    let closeBtn = document.querySelector("#btn");

    closeBtn.addEventListener("click", () => {
        sidebar.classList.toggle("open");
    });

    // Dropdown functionality for submenus
    document.querySelectorAll('.has-submenu > a').forEach(anchor => {
        anchor.addEventListener('click', (e) => {
            e.preventDefault();
            const listItem = anchor.parentElement;
            listItem.classList.toggle('show');
        });
    });
</script>
</body>
</html>
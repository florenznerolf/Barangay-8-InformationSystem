<?php 
    error_reporting(E_ALL ^ E_WARNING);
    include('classes/resident.class.php');
    $userdetails = $bmis->get_userdata();

    $dt = new DateTime("now", new DateTimeZone('Asia/Manila'));
    $tm = new DateTime("now", new DateTimeZone('Asia/Manila'));
    $cdate = $dt->format('Y/m/d');
    $ctime = $tm->format('H');
?>

<!DOCTYPE html> 
<html>
<head> 
    <title>WEB-BASED BARANGAY INFORMATION AND SERVICE MANAGEMENT SYSTEM</title>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="../BarangaySystem/customcss/pagestyle.css" rel="stylesheet" type="text/css">
    <link href="../BarangaySystem/bootstrap/css/bootstrap.css" rel="stylesheet" type="text/css">
    <script src="https://kit.fontawesome.com/67a9b7069e.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        /* Make video background cover whole page */
        #bg-video {
            position: fixed;
            right: 0;
            bottom: 0;
            min-width: 100%;
            min-height: 100%;
            z-index: -1;
            object-fit: cover;
            filter: brightness(70%);
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            color: white;
        }
        
        /* Header bar */
        .header-bar {
            background-color: #d2691e;
            padding: 10px 35px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .header-bar .left-logos img {
            height: 80px;
            margin-right: 8px;
        }
        .header-bar .nav-links {
            flex-grow: 1;
            text-align: center;
            margin-left: 500px;
        }
        .header-bar .nav-links a {
            color: white;
            margin: 0 30px;
            text-decoration: none;
            font-weight: 600;
            font-size: 20px;
            margin-left: 25px;
        }
        .header-bar .nav-links a:hover {
            text-decoration: underline;
        }
        .header-bar .dropdown button {
            background-color: #28a745;
            color: #fff;
            font-weight: bold;
        }

        html, body {
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .container {
            flex: 1;
        }

        /* Footer */
        .footer {
            margin-top: auto;
            margin-bottom: 0;
            background: #022b3a;
            color: #ccc;
            padding: 80px 40px 0px;
        }
        .footer .footer-row {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            margin-top: 0px;
            margin-left: 200px;
        }
        .footer-col {
            flex: 1;
            min-width: 220px;
            margin: 10px;
        }
        .footer h4 {
            color: #fff;
            margin-bottom: 30px;
            font-size: 30px;
            font-weight: 600;
        }
        .footer p, .footer a {
            color: #bbb;
            font-size: 20px;
            text-decoration: none;
        }
        .footer a:hover {
            color: #fff;
        }
        .footer .social a {
            display: inline-block;
            width: 35px;
            height: 35px;
            line-height: 35px;
            text-align: center;
            border: 1px solid #444;
            border-radius: 50%;
            margin: 0 5px;
            color: #bbb;
            transition: 0.3s;
        }
        .footer .social a:hover {
            background: #f97316;
            border-color: #f97316;
            color: #fff;
        }
        .footer-bottom {
            border-top: 1px solid #444;
            padding-top: 15px;
            text-align: center;
            font-size: 13px;
            color: #999;
        }

        /* Back to top button */
        .top-link {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #f97316;
            border-radius: 50%;
            padding: 15px;
            display: none;
            cursor: pointer;
        }
        .top-link svg { fill: white; }

        /* About Section */
            .about-section {
            margin-top: 750px;   /* adjust this value */
            margin-bottom: 0px;
            background: #fff;
            color: #fff;
            padding: 150px 100px;
            display: flex;
            align-items: end;
            justify-content: space-between;
            gap: 0px;
        }

        .about-section img {
            max-width: 100%;
            border-radius: 10px;
        }
        .about-text h2 {
            font-size: 40px;
            font-weight: bold;
            color: #022b3a;
            margin-left: 150px;
        }
        .about-text p {
            font-size: 20px;
            color: #000000;
            margin-top: 20px;
            margin-left: 150px;
        }
        .about-text .btn {
            margin-top: 20px;
            margin-right: 15px;
        }
        .about-text .btn-orange {
            background: #f97316;
            color: #fff;
            border: none;
        }
        .about-text .btn-outline {
            border: 2px solid #f97316;
            color: #f97316;
            background: none;
        }
    </style>
</head>
<body>

    <!-- Background Video -->
    <video autoplay muted loop id="bg-video">
        <source src="icons/AQNYJdLBe6dBWHk1VYS9xlhs6MnLgFRQxkCHAmYBSWuxGJ_CFBVqI0Z_BW4PpVp6kmf6BMhs_sHQmM7sWCJdN9mEsHoW07gOojvjgoynqI7apA.mp4" type="video/mp4">
        Your browser does not support the video tag.
    </video>

    <!-- Header Bar -->
    <div class="header-bar">
        <div class="left-logos d-flex align-items-center">
            <img src="../BarangaySystem/icons/logo1.png" alt="Logo 1">
            <img src="../BarangaySystem/icons/logo2.png" alt="Logo 2">
            <img src="../BarangaySystem/icons/logo3.png" alt="Logo 3">
        </div>
        <div class="nav-links">
             <a href="resident_homepage.php">Home</a>
            <a href="resident_services.php">Barangay Services</a>
            <a href="resident_announcements.php">Community Announcements</a>
            <a href="resident_incident.php">Incident Report</a>
        </div>
        <div class="dropdown">
            <button class="btn btn-success dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                <?= $userdetails['surname']; ?>, <?= $userdetails['firstname']; ?>
            </button>
            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                <li><a class="dropdown-item" href="resident_profile.php?id_resident=<?= $userdetails['id_resident']; ?>"><i class="fas fa-user me-2"></i>Profile</a></li>
                <li><a class="dropdown-item" href="resident_changepass.php?id_resident=<?= $userdetails['id_resident']; ?>"><i class="fas fa-lock me-2"></i>Change Password</a></li>
                <li><a class="dropdown-item text-danger" href="logout.php"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>

        <!-- Your Content Section -->
    <div class="container text-center" style="padding: 80px 20px;">
        <h1>Welcome to Bagong Barangay 8</h1>
        <p>Bagong Barangay 8, has a new reputation to make,</p>
    </div>

    <div class="about-section">
        <div class="about-image">
            <img src="icons/Homepagee.jpg" alt="Donation">
        </div>
        <br> <br>
        <div class="about-text">
            <h2>Bagong 🧡 Barangay 8 💚</h2>
            <p>"Barangay 8 envisions a peaceful, progressive, and united community where every resident enjoys a safe environment, equal opportunities, and access to sustainable programs that uplift the quality of life. Guided by transparency, inclusivity, and shared responsibility, we strive to build a barangay that is resilient, empowered, and nurturing for present and future generations."</p>
            <p><strong style="color:#f97316;"> Punong Barangay Ricardo Villanueva</strong></p>
            <p>Tuloy tuloy na aksyon at malasakit ng ating Punong Barangay & Council para sa ating minamahal na Bagong Barangay 8   </p>
        </div>
    </div>


    <div class="footer">
        <div class="footer-row">
            <div class="footer-col">
                <h4>Barangay Information System </h4>
                <p>Providing accessible community services, announcements, and reports for every resident.</p>
                <div class="social">
                    <a href="https://www.facebook.com/bb8caloocanofficial"><i class="fab fa-facebook-f"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-youtube"></i></a>
                    <a href="#"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>
            <div class="footer-col">
                <h4>Address</h4>
                <p><i class="fas fa-map-marker-alt"></i> Sinilyasi st., cor. Sugpo alley, Kaunlaran Village, Caloocan, Philippines</p>
                <p><i class="fas fa-phone"></i> 285514315</p>
                <p><i class="fas fa-envelope"></i> bb8caloocanofficial@gmail.com</p>
            </div>
             <div class="footer-col">
                <h4>Emergency Hotlines </h4>
              <p><i class="fas fa-phone"></i> (63) 905 547 7817 PDDRRMO</p>
                <p><i class="fas fa-phone"></i> (02) 8287 4812 Police Department</p>
                <p><i class="fas fa-phone"></i>(02) 3106527 Fire Department</p>
            </div>
            
            

    <!-- Back to Top Button -->
    <a href="#" class="top-link" id="js-top" title="Back to Top">
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 12 6"><path d="M12 6H0l6-6z"/></svg>
    </a>

    <!-- JS for Scroll-to-top -->
    <script>
        const scrollToTopButton = document.getElementById('js-top');
        window.addEventListener("scroll", () => {
            scrollToTopButton.style.display = window.scrollY > 100 ? "block" : "none";
        });

        scrollToTopButton.onclick = function(e) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    </script>
</body>
</html>

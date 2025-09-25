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
        
        body {
            background-image: url('icons/registerr.jpg');
            background-size: cover;
            background-repeat: no-repeat;
            background-position: center;
            background-attachment: fixed;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
         
         /* Header bar */
        .header-bar {
            background-color: #d2691e; /* orange header */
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
            margin-left: 485px;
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
        .card {
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            padding: 30px;
            margin: 10px;
            transition: transform 0.2s ease-in-out;
        }
        .card:hover { transform: scale(1.05); }
        .card img {
            height: 120px;
            object-fit: contain;
            margin-bottom: 15px;
        }
        .card h4 { color: #333; font-weight: 600; }
        .top-link {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #007bff;
            border-radius: 50%;
            padding: 15px;
            display: none;
            cursor: pointer;
        }
        .top-link svg { fill: white; }
    </style>
</head>
<body>

    <!-- Header Bar (copied from 2nd picture style) -->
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
    <!-- Announcement -->
      <?php 
    $view = $bmis->view_announcement();

    if($view > 0 ) { ?>
    <table class="table table-dark table-responsive">
        <thead style="display:none"> 
            <tr>
                <th> Announcement </th>
            </tr>
        </thead>
        <tbody style="display:none"> 
        <?php if(is_array($view)) {?>
            <?php foreach($view as $view) {?>
                <tr>
                    <td> <?= $view['event'];?> </td>             
                </tr>
            <?php }?>
        <?php } ?>
        </tbody>
    </table>

    <div class="alert alert-info alert-dismissible fade show" role="alert"
         style="
            margin-top: 4%; 
            margin-left: 17.5%;
            margin-bottom: 1.5%;
            border-radius: 20px; 
            width: 65%;
            height: auto;
            padding: 30px;
            background: linear-gradient(135deg, #28a745, #218838);
            color: #fff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
            position: relative;
            text-align: center;
         ">
        
        <h3 style="font-weight: bold; margin-bottom: 2px;">📢 ANNOUNCEMENT!</h3>
        <hr style="border-top: 1px solid rgba(255,255,255,0.4);"> 
        <p style="font-size: 2.1rem; line-height: 2.6;"> 
            <?= $view['event'];?> 
        </p>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"
                style="
                    position: absolute;
                    top: 15px;
                    right: 20px;
                    color: #fff;
                    font-size: 1.5rem;
                    font-weight: bold;
                    opacity: 0.9;
                ">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>

<?php 
    } else {
        // No announcements
    }
?>
           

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




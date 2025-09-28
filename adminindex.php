<!DOCTYPE html>
<?php
session_start();
if (isset($_SESSION['adminemail'])) {
} else {
    echo "<script>if(alert('Please Log in')){window.location.href='adminlogin.php'} else{window.location.href='adminlogin.php'}</script>";
}
?>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Admin</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600&family=Roboto:wght@500;700&display=swap" rel="stylesheet">

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="admincss/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="admincss/style.css" rel="stylesheet">
</head>

<body>
    <div class="container-fluid position-relative d-flex p-0">
        <!-- Spinner Start -->
        <div id="spinner" class="show bg-dark position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
            <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
                <span class="sr-only">Loading...</span>
            </div>
        </div>
        <!-- Spinner End -->


        <!-- Sidebar Start -->
        <div class="sidebar pe-4 pb-3">
            <nav class="navbar bg-secondary navbar-dark">
                <a href="index.html" class="navbar-brand mx-4 mb-3">
                    <h3 class="text-primary"><i class="fa fa-user-edit me-2"></i>Admin</h3>
                </a>
                <div class="d-flex align-items-center ms-4 mb-4">
                    <div class="position-relative">
                        <img class="rounded-circle" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                        <div class="bg-success rounded-circle border border-2 border-white position-absolute end-0 bottom-0 p-1"></div>
                    </div>
                    <div class="ms-3">
                        <h6 class="mb-0">Prasad Agale</h6>
                        <span>Admin</span>
                    </div>
                </div>
                <div class="navbar-nav w-100">
                <a href="" class="nav-item nav-link active"><i class="fa fa-tachometer-alt me-2"></i>Dashboard</a>
                    <a href="add_pet.php" class="nav-item nav-link"><i class="fa fa-th me-2"></i>Add Pets</a>
                    <a href="doctors.php" class="nav-item nav-link"><i class="fa fa-keyboard me-2"></i>Doctors</a>
                    <a href="complains.php" class="nav-item nav-link"><i class="fa fa-table me-2"></i>Complains</a>
                    <a href="pets.php" class="nav-item nav-link"><i class="fa fa-chart-bar me-2"></i>Pets</a>
                    <a href="adopted.php" class="nav-item nav-link"><i class="fa fa-keyboard me-2"></i>Adopted</a>
                </div>
            </nav>
        </div>
        <!-- Sidebar End -->


        <!-- Content Start -->
        <div class="content">
            <!-- Navbar Start -->
            <nav class="navbar navbar-expand bg-secondary navbar-dark sticky-top px-4 py-0">
                <a href="index.html" class="navbar-brand d-flex d-lg-none me-4">
                    <h2 class="text-primary mb-0"><i class="fa fa-user-edit"></i></h2>
                </a>
                <a href="#" class="sidebar-toggler flex-shrink-0">
                    <i class="fa fa-bars"></i>
                </a>
                <div class="navbar-nav align-items-center ms-auto">
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                            <img class="rounded-circle me-lg-2" src="img/user.jpg" alt="" style="width: 40px; height: 40px;">
                            <span class="d-none d-lg-inline-flex">Prasad Agale</span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end bg-secondary border-0 rounded-0 rounded-bottom m-0">
                            <a href="logout.php" class="dropdown-item">Log Out</a>
                        </div>
                    </div>
                </div>
            </nav>
            <!-- Navbar End -->


            <!-- Sale & Revenue Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="row g-4">
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                            <i class="fa fa-chart-line fa-3x text-primary"></i>
                            <div class="ms-3">
                                <p class="mb-2">Complains</p>
                                <h6 class="mb-0"><?php
                                 $conn = mysqli_connect("localhost", "root", "", "animal_welfare");
                                 $sql = "SELECT * FROM complains";
                                 $result = mysqli_query($conn, $sql);
                                 echo mysqli_num_rows($result);
                                ?></h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                            <i class="fa fa-chart-bar fa-3x text-primary"></i>
                            <div class="ms-3">
                                <p class="mb-2">Pets</p>
                                <h6 class="mb-0"><?php
                                 $conn = mysqli_connect("localhost", "root", "", "animal_welfare");
                                 $sql = "SELECT * FROM pets";
                                 $result = mysqli_query($conn, $sql);
                                 echo mysqli_num_rows($result);
                                ?></h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                            <i class="fa fa-chart-area fa-3x text-primary"></i>
                            <div class="ms-3">
                                <p class="mb-2">Doctors</p>
                                <h6 class="mb-0"><?php
                                 $conn = mysqli_connect("localhost", "root", "", "animal_welfare");
                                 $sql = "SELECT * FROM doctors";
                                 $result = mysqli_query($conn, $sql);
                                 echo mysqli_num_rows($result);
                                ?></h6>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-xl-3">
                        <div class="bg-secondary rounded d-flex align-items-center justify-content-between p-4">
                            <i class="fa fa-chart-pie fa-3x text-primary"></i>
                            <div class="ms-3">
                                <p class="mb-2">Pets Adopted</p>
                                <h6 class="mb-0"><?php
                                 $conn = mysqli_connect("localhost", "root", "", "animal_welfare");
                                 $sql = "SELECT * FROM adopted";
                                 $result = mysqli_query($conn, $sql);
                                 echo mysqli_num_rows($result);
                                ?></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container-fluid pt-4 px-4">
                <div class="bg-secondary rounded-top p-4">
                    <div class="display" id="display_area">
                        <div class="container-fluid pt-4 px-4">
                            <div class="bg-secondary text-center rounded p-4">
                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <h6 class="mb-0">Animals</h6>
                                    <a class="mb-7" href="pets.php"><button>VIEW ALL</button></a>
                                </div>
                                <div class="table-responsive">
                                    <table class="table text-start align-middle table-bordered table-hover mb-0">
                                        <thead class="table_head">
                                            <tr class="text-white">
                                                <th scope="col">ID</th>
                                                <th scope="col">PET</th>
                                                <th scope="col">NAME</th>
                                                <th scope="col">AGE</th>
                                                <th scope="col">CATEGORY</th>
                                                <th scope="col">STORY</th>
                                            </tr>
                                        </thead>
                                        <tbody class="table_body" id="table_body">
                                            <?php
                                            $conn = mysqli_connect("localhost", "root", "", "animal_welfare");
                                            $sql = "SELECT * FROM pets limit 4";
                                            $result = mysqli_query($conn, $sql);
                                            if (mysqli_num_rows($result) > 0) {
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    echo "<tr>";
                                                    echo "<th>" . $row['id'] . "</th>";
                                                    echo "<th><a href='../Animal Welfare And Wellness Final/Pet_Images/" . $row['Pet_Image'] . "'> <img src='../Animal Welfare And Wellness Final/Pet_Images/" . $row['Pet_Image'] . "' width='50' height='50'></a></th>";
                                                    echo "<th>" . $row['Pet_Name'] . "</th>";
                                                    echo "<th>" . $row['Pet_Age'] . "</th>";
                                                    echo "<th>" . $row['Pet_Category'] . "</th>";
                                                    echo "<th>" . $row['Pet_Story'] . "</th>";
                                                    echo "</tr>";
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="display" id="display_area">
                        <div class="container-fluid pt-4 px-4">
                            <div class="bg-secondary text-center rounded p-4">
                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <h6 class="mb-0">DOCTORS</h6>
                                    <a class="mb-7" href="doctors.php"><button>VIEW ALL</button></a>
                                </div>
                                <div class="table-responsive">
                                    <table class="table text-start align-middle table-bordered table-hover mb-0">
                                        <thead class="table_head">
                                            <tr class="text-white">

                                                <th scope="col">NAME</th>
                                                <th scope="col">MOBILE</th>
                                                <th scope="col">ADDRESS</th>
                                                <th scope="col">AREA VISITS</th>
                                                <th scope="col">EXPERIENCE</th>
                                                <th scope="col">QUALIFICATION</th>
                                                <th scope="col">PROOF</th>
                                                <th scope="col">REASON</th>
                                            </tr>
                                        </thead>
                                        <tbody class="table_body" id="table_body">
                                            <?php
                                            $conn = mysqli_connect("localhost", "root", "", "animal_welfare");
                                            $sql = "SELECT * FROM doctors limit 4";
                                            $result = mysqli_query($conn, $sql);
                                            if (mysqli_num_rows($result) > 0) {
                                                while ($row = mysqli_fetch_assoc($result)) {
                                                    echo "<tr>";

                                                    echo "<th>" . $row['name'] . "</th>";
                                                    echo "<th>" . $row['mobile'] . "</th>";
                                                    echo "<th>" . $row['address'] . "</th>";
                                                    echo "<th>" . $row['area'] . "</th>";
                                                    echo "<th>" . $row['experience'] . "</th>";
                                                    echo "<th>" . $row['qualification'] . "</th>";
                                                    echo "<th><a href='../Animal Welfare And Wellness Final/Doctor_Proofs/" . $row['idproof'] . "'> <img src='../Animal Welfare And Wellness Final/Doctor_Proofs/" . $row['idproof'] . "' width='50' height='50'></a></th>";
                                                    echo "<th>" . $row['reason'] . "</th>";

                                                    echo "</tr>";
                                                }
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="display" id="display_area">
                        <div class="container-fluid pt-4 px-4">
                            <div class="bg-secondary text-center rounded p-4">
                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <h6 class="mb-0">ADOPTED PETS</h6>
                                    <a class="mb-7" href="adopted.php"><button>VIEW ALL</button></a>
                                </div>
                                <div class="table-responsive">
                                    <table class="table text-start align-middle table-bordered table-hover mb-0">
                                        <thead class="table_head">
                                            <tr class="text-white">
                                               
                                                <th scope="col">PET ID</th>
                                                <th scope="col">PROOF</th>
                                                <th scope="col">ADOPTER NAME</th>
                                                <th scope="col">ADOPTER EMAIL</th>
                                                <th scope="col">ADOPTER ADDRESS</th>
                                                <th scope="col">REASON</th>
                                            </tr>
                                        </thead>
                                        <tbody class="table_body" id="table_body">
                                        <?php
                                                $conn=mysqli_connect("localhost","root","","animal_welfare");
                                                $sql="SELECT * FROM adopted limit 4";
                                                $result=mysqli_query($conn,$sql);
                                                if(mysqli_num_rows($result)>0){
                                                    while($row=mysqli_fetch_assoc($result)){
                                                        echo "<tr>";
                                                        echo "<th>".$row['pet_id']."</th>";
                                                        echo "<th><a href='../Animal Welfare And Wellness Final/Adopter_Proof/".$row['Adopter_Idproof']."'> <img src='../Animal Welfare And Wellness Final/Adopter_Proof/".$row['Adopter_Idproof']."' width='50' height='50'></a></th>";
                                                        echo "<th>".$row['Adopter_Name']."</th>";
                                                        echo "<th>".$row['Adopter_Contact']."</th>";
                                                        echo "<th>".$row['Adopter_Address']."</th>";
                                                        echo "<th>".$row['Reason']."</th>";
                                                        echo "</tr>";
                                                    }
                                                }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="display" id="display_area">
                        <div class="container-fluid pt-4 px-4">
                            <div class="bg-secondary rounded p-4">
                                <div class="d-flex align-items-center justify-content-between mb-4">
                                    <h6 class="mb-0">COMPLAINS</h6>
                                    <a class="mb-7" href='complains.php'><button>VIEW ALL</button></a>
                                </div>


                                <?php
                                $conn = mysqli_connect("localhost", "root", "", "animal_welfare");
                                $sql = "SELECT * FROM complains LIMIT 2";
                                $result = mysqli_query($conn, $sql);
                                if (mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        echo "<div class='text-left container border'>";
                                        echo "<h4>" . $row['Subject'] . "</h4>";
                                        echo "<p>" . $row['Name'] . "</p>";
                                        echo "<p style='word-wrap:break-word'>" . $row['Message'] . "</p>";
                                        echo "<p>Email:" . $row['Email'] . "</p>";
                                        echo "<p>Mobile:" . $row['Phone_No'] . "</p>";
                                        echo "</div>";
                                    }
                                }
                                ?>

                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer Start -->
            <div class="container-fluid pt-4 px-4">
                <div class="bg-secondary rounded-top p-4">
                    <div class="row">
                        <div class="col-12 col-sm-6 text-center text-sm-start">
                            &copy; <a href="#">@AnimalWelfareAndWellness</a>, All Right Reserved.
                        </div>
                        <div class="col-12 col-sm-6 text-center text-sm-end">
                            <!--/*** This template i;s free as long as you keep the footer author’s credit link/attribution link/backlink. If you'd like to use the template without the footer author’s credit link/attribution link/backlink, you can purchase the Credit Removal License from "https://htmlcodex.com/credit-removal". Thank you for your support. ***/-->
                            Designed By <a>Group No : 11</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Footer End -->
        </div>
        <!-- Content End -->


        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="lib/chart/chart.min.js"></script>
    <script src="lib/easing/easing.min.js"></script>
    <script src="lib/waypoints/waypoints.min.js"></script>
    <script src="lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="lib/tempusdominus/js/moment.min.js"></script>
    <script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

    <!-- Template Javascript -->
    <script src="js/main.js"></script>
</body>

</html>
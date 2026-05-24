<!doctype html>
<html lang="lo">
    <head>
        <meta charset="UTF-8" />
        <meta content="width=device-width,initial-scale=1" name="viewport" />
        <title>ຮຽນຮູ້ກ່ຽວກັບ Bootstrap 5</title>
        <link href="http://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link href="http://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" rel="stylesheet" />
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <header>
            <nav aria-label="First navbar example" class="bg-dark navbar navbar-dark">
                <div class="container-fluid">
                    <a class="navbar-brand" href="#">
                        <i class="fa-building fa-regular text-bg-white"></i>
                        Nongtang School
                    </a>
                    <button class="navbar-toggler" type="button" aria-controls="navbarsExample01" data-bs-target="#navbarsExample01" data-bs-toggle="collapse" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarsExample01">
                        <form role="search">
                            <input aria-label="Search" class="form-control" placeholder="Search" type="search" />
                        </form>
                    </div>
                </div>
            </nav>
        </header>
        <main class="main-content" style="height: 92vh;">
            <div class="d-flex align-items-start w3 h-100">
                <div class="nav flex-column me-3 nav-pills bg-dark w-25 h-100" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                    <a href="home.php" target="content-frame" class="w-100"><button class="nav-link active text-start text-white w-100" type="button"  data-bs-toggle="pill"><i class="fa-regular fa-house text-white"></i> Home</button></a>
                    <a href="student.php" target="content-frame" class="w-100"><button class="nav-link text-start text-white w-100" type="button" data-bs-toggle="pill"><i class="fa-solid fa-people-roof text-white me-1"></i>Student</button></a>
                    <a href="#" class="w-100"><button class="nav-link text-start text-white w-100" type="button" data-bs-toggle="pill" ><i class="fa-solid fa-book text-white me-1"></i>Course</button></a>
                    <a href="#" class="w-100"><button class="nav-link text-start text-white w-100" type="button" data-bs-toggle="pill"><i class="fa-solid fa-school-circle-check me-1 text-white"></i>Register</button></a>
                    <a href="#" class="w-100"><button class="nav-link text-start text-white w-100" type="button" data-bs-toggle="pill"><i class="fa-solid fa-money-bill-1-wave me-1 text-white"></i>Payment</button></a>
                    <a href="#" class="w-100"><button class="nav-link text-start text-white w-100" type="button" data-bs-toggle="pill"><i class="fa-solid fa-cloud-bolt me-1 text-white"></i>Story</button></a>
                </div>
                <div class="frame w-100 mt-3 me-3" style="height: 96%;">
                    <iframe class=" w-100 h-100" name="content-frame" src="home.php" frameborder="0"></iframe>
                </div>
                
            </div>
        </main>
        <script src="http://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


    </body>
</html>

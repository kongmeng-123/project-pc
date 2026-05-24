<!doctype html>
<html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta content="width=device-width,initial-scale=1" name="viewport" />
        <title>Document</title>
        <link href="http://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" />
        <link href="http://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" rel="stylesheet" />
    </head>
    <body>
        <div class="content w-86">
            <div class="bg-primary-subtle nav ps-2 rounded-top-3" style="width: 100%; display: flex; justify-content: space-between">
                <div class="d-flex align-items-center gap-2 icon">
                    <i class="fa-solid fa-chart-column me-1"></i>
                    <h4>Student</h4>
                </div>
                <div class="p-2 d-flex" style="gap: 10px">
                    <input aria-label="Search" class="form-control me-2" placeholder="Search" type="search" style="width: 200px;"/>
                    <a href="add-page.php" target="content-frame"><button class="btn btn-light " type="button"><i class="fa-solid fa-plus"></i>Add</button></a>
                    <a href="#"><button class="btn btn-light" type="button"><i class="fa-solid fa-file-import me-1"></i>Report</button></a>
                    <a href="#"><button class="btn btn-light" type="button"><i class="fa-solid fa-file-pdf me-1"></i>PDF</button></a>
                </div>
            </div>
            <table class="table table-striped table-success">
                <tr>
                    <th style="width: 6%">ID</th>
                    <th style="width: 20%">FirstName</th>
                    <th style="width: 20%">Lastname</th>
                    <th style="width: 10%">Year</th>
                    <th style="width: 25%">Manage</th>
                </tr>
                <tr>
                    <td>1</td>
                    <td>kongmeng</td>
                    <td>thor</td>
                    <td>2</td>
                    <td>
                        <a href="student_detail.php" target="content-frame" class="text-decoration-none">
                            <button class="btn text-white bg-primary">
                                <i class="fa-solid fa-magnifying-glass"></i>
                                View detail
                            </button>
                        </a>
                        <a href="#" class="text-decoration-none">
                            <button class="btn text-white bg-warning">
                                <i class="fa-solid fa-pencil"></i>
                                Edit
                            </button>
                        </a>
                        <a href="#" class="text-decoration-none">
                            <button class="btn text-white bg-danger">
                                <i class="fa-solid fa-trash-can"></i>
                                Delete
                            </button>
                        </a>
                    </td>
                </tr>
            </table>
        </div>
        <!-- <button class="btn bg-danger text-white rounded-3 shadow-lg ">Click</button> -->
        <script src="http://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>


    </body>
</html>

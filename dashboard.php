<?php 

session_start();

if (!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit;
}

$adminName = $_SESSION['user']['name'];

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Employees</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body class="bg-light">

    <div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Welcome, <?=$adminName ?></h4>
         <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Employees</h4>
        <button class="btn btn-primary btn-sm" id="addEmployeeBtn">Add Employee</button>
    </div>

    <!-- Search With Name or Department -->
    <div class="row mb-3">
        <div class="col-md-6">
        <input type="text" id="searchQuery" class="form-control" placeholder="Search by name or department">
        </div>
        <div class="col-md-2">
        <button class="btn btn-secondary" id="resetFilters">Reset</button>
        </div>
    </div>

    <!-- EMPloyee Table -->
    <div id="employeeTable"></div>

    </div>

    <!-- add emoloyee modal -->
    <div class="modal fade" id="addEmployeeModal" tabindex="-1" aria-labelledby="addEmployeeModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <form id="addEmployeeForm" enctype="multipart/form-data">
                <div class="modal-content">
                    <div class="modal-header">
                    <h5 class="modal-title">Add New Employee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body">
                    <div id="formAlert" class="text-danger mb-2"></div>

                    <div class="mb-3">
                        <label for="emp_name" class="form-label">Name</label>
                        <input type="text" class="form-control" name="name" id="emp_name" required>
                    </div>

                    <div class="mb-3">
                        <label for="emp_email" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="emp_email" required>
                    </div>

                    <div class="mb-3">
                        <label for="emp_department" class="form-label">Department</label>
                        <input type="text" class="form-control" name="department" id="emp_department" required>
                    </div>

                    <div class="mb-3">
                        <label for="emp_manager" class="form-label">Manager</label>
                        <input type="text" class="form-control" name="manager" id="emp_manager" required>
                    </div>

                    <div class="mb-3">
                        <label for="emp_status" class="form-label">Status</label>
                        <select class="form-control" name="status" id="emp_status">
                        <option value="0">Probation</option>
                        <option value="1">Permenent</option>
                        </select>
                    </div>
                    </div>
                    <div class="mb-3">
                        <label for="emp_doc" class="form-label">Upload Document (PDF,doc,docx)</label>
                        <input type="file" name="document" class="form-control mb-2" accept=".pdf,.doc,.docx">
                    </div>

                    <div class="modal-footer">
                        <button id="add-btn" type="submit" class="btn btn-success add-btn">Add Employee</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- EMployee Details Modal -->
    <div class="modal fade" id="viewEmployeeModal" tabindex="-1" aria-labelledby="viewEmployeeModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Employee Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="employeeDetail">
                </div>
            </div>
        </div>
    </div>


<script>
    function loadEmployees(page = 1) {
        const search = $("#searchQuery").val();

        $.ajax({
            url: "ajax/fetch_employees.php",
            type: "GET",
            data: { page: page, search: search },
            success: function (data) {
                $("#employeeTable").html(data);
            }
        });
    }

    $("#searchQuery").on("keyup", function () {
        loadEmployees();
    });

    $("#resetFilters").on("click", function () {
        $("#searchQuery").val('');
        loadEmployees();
    });

    $(document).on("click", ".pagination a", function (e) {
        e.preventDefault();
        const page = $(this).data("page");
        loadEmployees(page);
    });

    $(document).ready(function () {
        loadEmployees();
    });


    $(document).on("click", ".pagination a", function (e) {
        e.preventDefault();
        let page = $(this).data("page");
        loadEmployees(page);
    });

    $(document).ready(function () {
        loadEmployees();

        $("#addEmployeeBtn").on("click", function () {
             $('#add-btn').text("Add Employee");
             const modal = new bootstrap.Modal(document.getElementById('addEmployeeModal'));
             modal.show();
        });
    });


    $("#addEmployeeForm").submit(function (e) {
    e.preventDefault();
    let formData = new FormData(this);
    $.ajax({
        url: "ajax/add_employee.php",
        type: "POST",
        data: formData,
        contentType: false,   
        processData: false,  
        success: function (response) {
            try {
                const res = JSON.parse(response);
                if (res.status === "redirect" && res.redirect_url) {
                    window.location.href = res.redirect_url;
                    return;
                }
            }   catch (e) {
           
                }
            if (response.trim() === "success") {
                $("#formAlert").removeClass("text-danger").addClass("text-success").text("Employee added successfully!");
                $("#addEmployeeForm")[0].reset();
                setTimeout(() => {
                    $("#addEmployeeModal").modal("hide");
                    loadEmployees(); 
                }, 1000);
            } else {
                $("#formAlert").removeClass("text-success").addClass("text-danger").text(response);
            }
        },
        error: function () {
            $("#formAlert").text("Something went wrong!");
        }
    });
});

$(document).on("click", ".viewBtn", function () {
    const empId = $(this).data("id");

    $.ajax({
        url: "ajax/view_employee.php",
        type: "POST",
        data: { id: empId },
        success: function (data) {
            $("#employeeDetail").html(data);

            const modal = new bootstrap.Modal(document.getElementById("viewEmployeeModal"));
            modal.show();
        },
        error: function () {
            $("#employeeDetail").html("<p class='text-danger'>Failed to load details.</p>");
        }
    });
});


$(document).on("click", ".editBtn", function () {
    const empId = $(this).data("id");

    $.ajax({
        url: "ajax/view_employee.php",
        type: "POST",
        data: { id: empId , json: 1 },
        dataType: "json",
        success: function (emp) {
            $("#emp_name").val(emp.name);
            $("#emp_email").val(emp.email);
            $("#emp_department").val(emp.department);
            $("#emp_manager").val(emp.manager);
            $("#emp_status").val(emp.status === "Permenent" ? 1 : 0);

            $("#emp_id").remove();
            $("#addEmployeeForm").append(`<input type="hidden" name="id" id="emp_id" value="${emp.id}">`);
            $('#add-btn').text("Update Employee");
            const modal = new bootstrap.Modal(document.getElementById("addEmployeeModal"));
            modal.show();
        },
        error: function () {
            alert("Failed to load employee for editing.");
        }
    });
});


$(document).on("click", ".deleteBtn", function () {
    const empId = $(this).data("id");

    if (confirm("Are you sure you want to delete this employee?")) {
        $.ajax({
            url: "ajax/delete_employee.php",
            type: "POST",
            data: { id: empId },
            success: function (response) {
                if (response.trim() === "deleted") {
                    alert("Employee deleted successfully.");
                    loadEmployees(); 
                } else {
                    alert("Failed to delete employee.");
                }
            },
            error: function () {
                alert("Something went wrong.");
            }
        });
    }
});



</script>

</body>
</html>
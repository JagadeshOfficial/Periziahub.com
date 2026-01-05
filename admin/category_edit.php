<?php
include('../includes/admin/header.php');
include('../includes/admin/sidebar.php');
include('../config/db.php');

$id = $_GET['edit'];
$query = mysqli_query($conn, "select * from job_category where id = '$id'");
while ($row = mysqli_fetch_array($query)) {
    $category = $row['category'];
    $des = $row['des'];
}
?>

<!-- Breadcrumbs -->
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb bg-transparent p-0 mb-0" style="font-size: 10px;">
        <li class="breadcrumb-item"><a href="admin_dashboard.php"
                class="text-primary-soft text-decoration-none">Dashboard</a></li>
        <li class="breadcrumb-item"><a href="category.php" class="text-primary-soft text-decoration-none">Job
                Categories</a></li>
        <li class="breadcrumb-item active text-white-50" aria-current="page">Update Category</li>
    </ol>
</nav>

<!-- Header -->
<div class="row align-items-center mb-4">
    <div class="col-md-7">
        <h4 class="fw-extrabold text-white mb-0" style="letter-spacing: -1px;">Update <span
                class="text-primary-gradient">Category</span></h4>
        <p class="text-white-50 extra-small fw-light mb-0">Modify job category details</p>
    </div>
</div>

<div class="row justify-content-center pb-5">
    <div class="col-lg-6">
        <div class="bg-glass-2 p-4 rounded-3 border border-white-5 shadow-lg animate__animated animate__fadeInUp">
            <div id="msg"></div>
            <form action="" method="post" name="category_form" id="category_form">
                <input type="hidden" name="id" id="id" value="<?php echo $_GET['edit']; ?>">
                <div class="row g-3">
                    <div class="col-md-12">
                        <label class="text-white-50 extra-small mb-1">Category Name</label>
                        <input type="text" name="category" id="category" value="<?php echo $category; ?>"
                            class="form-control bg-dark border-secondary text-white small py-2 px-3"
                            placeholder="Enter Category Name" required>
                    </div>
                    <div class="col-md-12">
                        <label class="text-white-50 extra-small mb-1">Description</label>
                        <textarea name="des" id="des"
                            class="form-control bg-dark border-secondary text-white small py-2 px-3" rows="6"
                            placeholder="Brief description..." required><?php echo $des; ?></textarea>
                    </div>

                    <div class="col-12 mt-4 text-center">
                        <button type="button" name="submit" id="submit"
                            class="btn btn-blur-indigo px-5 py-2 rounded-3 small fw-bold" style="color: #818cf8;">
                            <i class="fas fa-save me-1"></i> Update Category
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    $(document).ready(function () {
        $("#submit").click(function () {
            var category = $("#category").val().trim();
            var des = $("#des").val().trim();

            if (category == '') {
                Swal.fire({ title: 'VALIDATION ERROR', text: 'Category Name is required.', icon: 'warning', customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' } });
                return false;
            }
            if (des == '') {
                Swal.fire({ title: 'VALIDATION ERROR', text: 'Description is required.', icon: 'warning', customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' } });
                return false;
            }

            var data = $("#category_form").serialize();

            $.ajax({
                type: "POST",
                url: "category_update.php",
                data: data,
                success: function (response) {
                    if (response.trim() == "Success") {
                        Swal.fire({
                            title: 'CATEGORY UPDATED',
                            text: 'Category details updated successfully.',
                            icon: 'success',
                            customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' }
                        }).then(() => {
                            window.location.href = 'category.php';
                        });
                    } else {
                        Swal.fire({
                            title: 'UPDATE ERROR',
                            text: response,
                            icon: 'error',
                            customClass: { popup: 'premium-swal', confirmButton: 'premium-confirm' }
                        });
                    }
                }
            });
        });
    });
</script>

<style>
    .text-primary-soft {
        color: #818cf8;
    }

    .extra-small {
        font-size: 10px;
    }
</style>
</body>

</html>
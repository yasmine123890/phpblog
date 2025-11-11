<?php 
require_once '../config.php'; 
include_once 'Admin_inc/Admin_head.php';
include_once 'Admin_inc/Admin_nav.php'; 
include_once 'Admin_inc/Admin_side-nav.php';
?>

<style>
    body {
        background-color: #FFF8F4;
    }

    .card {
        border: 1px solid #EAD9D9;
        border-radius: 15px;
        box-shadow: 0 4px 8px rgba(93, 104, 138, 0.1);
        background-color: #FFFFFF;
    }

    .card-header {
        background: linear-gradient(90deg, #F7A8A1, #DC143C);
        color: white;
        font-weight: 600;
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
    }

    h1 {
        color: #5D688A;
        font-weight: 600;
    }

    .breadcrumb-item.active {
        color: #5D688A;
    }

    .btn-success {
        background: linear-gradient(90deg, #F7A8A1, #DC143C);
        border: none;
        font-weight: 500;
        transition: 0.3s ease;
    }
    .btn-success:hover {
        background: linear-gradient(90deg, #DC143C, #A31632);
        transform: translateY(-2px);
    }

    .btn-outline-primary {
        color: #5D688A;
        border-color: #5D688A;
        transition: 0.3s;
    }
    .btn-outline-primary:hover {
        background-color: #5D688A;
        color: white;
    }

    .btn-outline-danger {
        color: #A31632;
        border-color: #A31632;
        transition: 0.3s;
    }
    .btn-outline-danger:hover {
        background-color: #A31632;
        color: white;
    }

    table thead {
        background-color: #5D688A;
        color: white;
    }

    table tbody tr:hover {
        background-color: #FFF0F0;
    }

    .row.g-4 {
        display: flex;
        flex-wrap: wrap;
        gap: 15px;
        justify-content: flex-start;
    }

    .col-xl-3, .col-md-6, .col-sm-12 {
        flex: 1 1 calc(25% - 15px);  
        box-sizing: border-box;
    }

    @media (max-width: 768px) {
        .col-xl-3, .col-md-6 {
            flex: 1 1 calc(50% - 15px);
        }
    }

    @media (max-width: 480px) {
        .col-xl-3, .col-md-6 {
            flex: 1 1 100%; 
        }
    }
</style>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Categories</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Categories</li>
            </ol>
        </div>

        <div class="container py-4">
            <!-- Add Category -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="bi bi-plus-circle"></i> Add New Category</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="add_category.php" class="row g-3">
                        <div class="col-md-4">
                            <label for="categoryName" class="form-label">Category Name</label>
                            <input type="text" class="form-control" id="categoryName" name="name" required>
                        </div>
                        <div class="col-md-6">
                            <label for="categoryDescription" class="form-label">Description</label>
                            <input type="text" class="form-control" id="categoryDescription" name="description" required>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-success w-100">
                                <i class="bi bi-plus-circle"></i> Add
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Categories Table -->
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0"><i class="bi bi-tags"></i> All Categories</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped align-middle text-center">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Description</th>
                                    <th>Created At</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                           $stmt = $pdo->query("SELECT * FROM categories ORDER BY cat_id ASC");
                                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                                    echo "<tr>
                                            <td>{$row['cat_id']}</td>
                                            <td>{$row['cat_name']}</td>
                                            <td>{$row['cat_desc']}</td>
                                            <td>{$row['created_at']}</td>
                                            <td>
                                                <a href='update_category.php?id={$row['cat_id']}' 
                                                   class='btn btn-sm btn-outline-primary me-1'>
                                                    <i class='bi bi-pencil'></i> Edit
                                                </a>
                                                <a href='delete_category.php?id={$row['cat_id']}' 
                                                   onclick=\"return confirm('Are you sure you want to delete this category? 🥺');\" 
                                                   class='btn btn-sm btn-outline-danger'>
                                                    <i class='bi bi-trash'></i> Delete
                                                </a>
                                            </td>
                                          </tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include_once 'Admin_inc/Admin_footer.php'; ?>

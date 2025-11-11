<?php require_once '../config.php'; ?>
<?php include_once 'Admin_inc/Admin_head.php'; ?>
<?php include_once 'Admin_inc/Admin_nav.php'; ?>
<?php include_once 'Admin_inc/Admin_side-nav.php'; ?>

<div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">pages</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">pages</li>
            </ol>
        </div>
    </main>
    <!-- Main Content Column -->
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">
        <div class="py-4">
            <!-- Page Title -->
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap
align-items-center pb-2 mb-3 border-bottom">
                <h1 class="h2"> <i class="bi bi-file-text"></i> Posts Management </h1>
                <!-- Add New Post Button -->
                <a href="addpost.php" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Add New Post
                </a>
            </div> <!-- d-flex -->
        </div> <!-- py-4 -->

        17
        <!-- Posts Table -->
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">All Posts</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Author</th>
                                <th>Status</th>
                                <th>Views</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Sample Post 1 -->
                            <tr>
                                <td>1</td>
                                <td>
                                    <strong>Welcome to Our Blog</strong>
                                </td>
                                <td>General</td>
                                <td>admin</td>
                                <td>

                                    <span class="badge bg-success">Published</span>

                                </td>
                                <td>156</td>
                                <td>Jan 15, 2025</td>
                                <td>

                                    <a href="edit.php?id=1" class="btn btn-sm btn-primary">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>

                                    18

                                    <a href="index.php?del_id=1" class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div> <!-- table-responsive -->
            </div> <!-- card-body -->
        </div> <!-- card -->

    </main>
    <?php include_once 'Admin_inc/Admin_footer.php'; ?>
<?php 
require_once 'classloader.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <?php include 'includes/navbar.php'; ?>
    <div class="container mt-4">
        <div class="page-wrapper bg-white rounded shadow-sm p-4">
            <h2 class="h3 text-center mb-4">Categories Management</h2>
            <!-- Add Category Form -->
            <form action="core/handleForms.php" method="POST">
                <div class="form-group mb-3">
                    <input type="text" class="form-control" name="category_name" placeholder="Enter new category name" required>
                </div>
                <button type="submit" class="btn btn-primary" name="insertCategoryBtn">Add Category</button>
            </form>
            <hr>
            <h3 class="h4 mt-4 mb-3">Existing Categories</h3>
            <!-- Categories List -->
            <?php if ($categories = $categoryObj->getCategories()): ?>
                <ul class="list-group">
                    <?php foreach ($categories as $category): ?>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <?= htmlspecialchars($category['category_name']) ?>
                            <div>
                                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#editModal<?= $category['category_id'] ?>">Edit</button>
                                <form action="core/handleForms.php" method="POST" class="d-inline ms-2">
                                    <input type="hidden" name="category_id" value="<?= $category['category_id'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm" name="deleteCategoryBtn" 
                                            onclick="return confirm('Are you sure you want to delete this category?')">Delete</button>
                                </form>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="text-muted">No categories found.</p>
            <?php endif; ?>

            <!-- Edit Modals -->
            <?php foreach ($categories as $category): ?>
                <div class="modal fade" id="editModal<?= $category['category_id'] ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="core/handleForms.php" method="POST">
                                <div class="modal-header">
                                    <h5 class="modal-title">Edit Category</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <input type="hidden" name="category_id" value="<?= $category['category_id'] ?>">
                                    <div class="form-group">
                                        <input type="text" class="form-control" name="category_name" 
                                               value="<?= htmlspecialchars($category['category_name']) ?>" required>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                    <button type="submit" class="btn btn-primary" name="editCategoryBtn"
                                        onclick="return confirm('Are you sure you want to edit this category?')">Edit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
<?php include 'app/views/layouts/header.php'; ?>
<div class="container mt-4">
    <h1>Category Details</h1>
    <p><strong>Category Name: </strong><?= $category['name']; ?></p>
    <p><strong>Created At: </strong><?= $category['created_at']; ?></p>
</div>
<?php include 'app/views/layouts/footer.php'; ?>

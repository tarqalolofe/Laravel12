<?php include 'app/views/layouts/header.php'; ?>
<div class="container mt-4">
    <h1>Product Details</h1>
    <div class="card">
        <img src="<?= $product['image']; ?>" class="card-img-top" alt="<?= $product['name']; ?>">
        <div class="card-body">
            <h5 class="card-title"><?= $product['name']; ?></h5>
            <p class="card-text"><?= $product['description']; ?></p>
            <p class="card-text"><strong>Price: </strong><?= $product['price']; ?></p>
            <p class="card-text"><strong>Category: </strong><?= $product['category_name']; ?></p>
        </div>
    </div>
</div>
<?php include 'app/views/layouts/footer.php'; ?>

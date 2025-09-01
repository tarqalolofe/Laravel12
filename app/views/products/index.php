<h1 class="mb-4">Products List</h1>
<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Price</th>
            <th>Category</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($products as $product): ?>
        <tr>
            <td><?= $product['id']; ?></td>
            <td><?= $product['name']; ?></td>
            <td><?= $product['price']; ?></td>
            <td><?= $product['category_id']; ?></td>
            <td>
                <a href="/products/edit/<?= $product['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="/products/delete/<?= $product['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<a href="/products/create" class="btn btn-primary">Create New Product</a>

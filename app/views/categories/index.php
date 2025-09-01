<h1>Categories List</h1>
<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($categories as $category): ?>
        <tr>
            <td><?= $category['id']; ?></td>
            <td><?= $category['name']; ?></td>
            <td><a href="/category/edit/<?= $category['id']; ?>">Edit</a> | <a href="/category/delete/<?= $category['id']; ?>">Delete</a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>
<a href="/category/create" class="btn btn-primary">Create New Category</a>

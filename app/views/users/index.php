<h1>Users List</h1>
<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($users as $user): ?>
        <tr>
            <td><?= $user['id']; ?></td>
            <td><?= $user['first_name'] . ' ' . $user['last_name']; ?></td>
            <td><?= $user['email']; ?></td>
            <td><a href="/users/edit/<?= $user['id']; ?>">Edit</a> | <a href="/users/delete/<?= $user['id']; ?>">Delete</a></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

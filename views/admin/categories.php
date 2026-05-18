<?php include __DIR__ . '/header.php'; include __DIR__ . '/menu.php'; ?>

<h2>Categories</h2>

<div class='card'>
    <form method='post' action='index.php?action=addCategory'>
        <input type='text' name='name' placeholder='Category Name' required>
        <input type='text' name='description' placeholder='Description'>
        <button>Add Category</button>
    </form>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $categories->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td>
                <a href='index.php?action=deleteCategory&id=<?php echo $row['id']; ?>'>Delete</a>
            </td>
        </tr>
    <?php } ?>
</table>

<?php include __DIR__ . '/footer.php'; ?>
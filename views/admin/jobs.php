<?php include __DIR__ . '/header.php'; include __DIR__ . '/menu.php'; ?>

<h2>Jobs</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Status</th>
        <th>Featured</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $jobs->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['title']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td><?php echo $row['is_featured']; ?></td>
            <td>
                <a href='index.php?action=toggleFeatured&id=<?php echo $row['id']; ?>'>Toggle Featured</a>
                <a href='index.php?action=deleteJob&id=<?php echo $row['id']; ?>'>Delete</a>
            </td>
        </tr>
    <?php } ?>
</table>

<?php include __DIR__ . '/footer.php'; ?>
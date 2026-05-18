<?php include __DIR__ . '/header.php'; include __DIR__ . '/menu.php'; ?>

<h2><?php echo $pageTitle; ?></h2>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Verified</th>
        <th>Active</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $users->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['is_verified']; ?></td>
            <td><?php echo $row['is_active']; ?></td>
            <td>
                <?php if ($row['is_verified'] == 0) { ?>
                    <a href='index.php?action=approveUser&id=<?php echo $row['id']; ?>'>Approve</a>
                <?php } ?>

                <a href='index.php?action=toggleUser&id=<?php echo $row['id']; ?>'>Toggle Active</a>
            </td>
        </tr>
    <?php } ?>
</table>

<?php include __DIR__ . '/footer.php'; ?>
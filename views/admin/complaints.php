<?php include __DIR__ . '/header.php'; include __DIR__ . '/menu.php'; ?>

<h2>Complaints</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Description</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php while ($row = $complaints->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['description']; ?></td>
            <td><?php echo $row['status']; ?></td>
            <td>
                <?php if ($row['status'] == 'open') { ?>
                    <a href='index.php?action=resolveComplaint&id=<?php echo $row['id']; ?>'>Resolve</a>
                <?php } else { ?>
                    Resolved
                <?php } ?>
            </td>
        </tr>
    <?php } ?>
</table>

<?php include __DIR__ . '/footer.php'; ?>
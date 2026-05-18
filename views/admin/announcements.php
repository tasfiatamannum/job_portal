<?php include __DIR__ . '/header.php'; ?>
<?php include __DIR__ . '/menu.php'; ?>

<h2>Announcements</h2>

<div class="card">
    <form method="post" action="index.php?action=addAnnouncement">
        <input type="text" name="title" placeholder="Title" required>
        <input type="text" name="message" placeholder="Message" required>
        <button type="submit">Add Announcement</button>
    </form>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Message</th>
        <th>Date</th>
    </tr>

    <?php while ($row = $announcements->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['title']; ?></td>
        <td><?php echo $row['message']; ?></td>
        <td><?php echo $row['created_at']; ?></td>
    </tr>
    <?php } ?>
</table>

<?php include __DIR__ . '/footer.php'; ?>
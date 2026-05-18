<?php include __DIR__ . '/header.php'; ?>

<div class="container">

    <div class="card small">

        <h2 style="text-align:center;">Admin Login</h2>

        <form method="post" action="index.php?action=login">

            <label>Email</label>
            <input type="email" name="email" placeholder="Enter email" required>

            <label>Password</label>
            <input type="password" name="password" placeholder="Enter password" required>

            <button type="submit">Login</button>

        </form>

    </div>

</div>

<?php include __DIR__ . '/footer.php'; ?>
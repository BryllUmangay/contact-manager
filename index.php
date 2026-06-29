<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Contact Manager</h1>

        <!-- Add Contact Form -->
        <div class="card">
            <h3>Add New Contact</h3>
            <form action="add.php" method="POST">
                <input type="text" name="name" placeholder="Full Name" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="text" name="phone" placeholder="Phone Number">
                <textarea name="address" placeholder="Address"></textarea>
                <button type="submit">Save Contact</button>
            </form>
        </div>

        <!-- Contact List -->
        <div class="card">
            <h3>Contact List</h3>
            <table>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Action</th>
                </tr>
                <?php
                $result = $conn->query("SELECT * FROM contacts ORDER BY created_at DESC");
                while ($row = $result->fetch_assoc()):
                ?>
                <tr>
                    <td><?= $row['name'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td><?= $row['phone'] ?></td>
                    <td><a href="delete.php?id=<?= $row['id'] ?>" onclick="return confirm('Delete this contact?')">Delete</a></td>
                </tr>
                <?php endwhile; ?>
            </table>
        </div>
    </div>
</body>
</html>
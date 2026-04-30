<?php
$pageTitle = 'Contact';
require_once 'includes/header.php';
include_once 'includes/navbar.php';
?>

<main>
    <h2>Contact Us</h2>
    <form action="../process/contact_process.php" method="POST">
        <input type="text" name="name" placeholder="Your Name" required>
        <input type="email" name="email" placeholder="Your Email" required>
        <textarea name="message" placeholder="Your Message" required></textarea>
        <button type="submit">Send</button>
    </form>
</main>

<?php include_once 'includes/footer.php'; ?>
<?php
$defaultLogo = "../admin/assets/images/icon/logo.png"; // Default admin logo
$logoPath = $defaultLogo;

if (isset($_SESSION['org_id'])  && !empty($_SESSION['company_logo'])) {
    $logoPath = "../" . $_SESSION['company_logo']; // Use organization’s uploaded logo
}
?>
<div class="logo">
    <a href="dashboard.php">
        <img src="<?php echo htmlspecialchars($logoPath); ?>" alt="logo">
    </a>
</div>

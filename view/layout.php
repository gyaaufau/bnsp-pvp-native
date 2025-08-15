<?php
function renderLayout($title, $content, $additionalHead = '') {
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Tailwind Config -->
    <script src="../assets/js/tailwind-config.js"></script>
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/custom.css">
    
    <?php echo $additionalHead; ?>
</head>
<body class="bg-gray-50">
    <?php echo $content; ?>
    
    <!-- Utilities JavaScript -->
    <script src="../assets/js/utils.js"></script>
    
    <!-- Alpine.js untuk interaktivitas -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
<?php
}
?>

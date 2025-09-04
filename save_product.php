<?php
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $product = isset($_POST['product']) ? trim($_POST['product']) : '';
        $quant = isset($_POST['quant']) ? trim($_POST['quant']) : '';
        $price = isset($_POST['price']) ? trim($_POST['price']) : '';

        if (empty($product) || empty($quant) || empty($price)) {
            header("Location: index.php");
            exit();
        }

        if ($quant <= 0 || $price <= 0) {
            header("Location: index.php");
            exit();
        }

        $file = 'products.json';
        $currentData = [];

        if (file_exists($file)) {
            $jsonContent = file_get_contents($file);
            $currentData = json_decode($jsonContent, true);
        }

        $currentData[] = [
            'product' => $product,
            'quant' => $quant,
            'price' => $price
        ];

        $newJsonContent = json_encode($currentData, JSON_PRETTY_PRINT);

        file_put_contents($file, $newJsonContent);

        header('Location: index.php');
        exit();
    } else {
        header('Location: index.php');
        exit();
    }
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Controle de estoque</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <h1>Controle de estoque</h1>

    <form action="save_product.php" method="post">

        <div class="input-box">
            <label for="product">Nome do produto:</label>
            <input type="text" name="product" id="product" required>
        </div>
        <div class="input-box row">
            <label for="quant">Quantidade no estoque:</label>
            <input type="number" name="quant" id="quant" min="1" required>
            <label for="price">Preço unitário:</label>
            <input type="number" name="price" id="price" min="1" required>
        </div>
        <button type="submit">Cadastrar</button>

    </form>

    <hr>

    <h2>Estoque de produtos:</h2>

    <table border="1">
        <thead>
            <tr>
                <th>Produto</th>
                <th>Quantidade</th>
                <th>Preço unitário</th>
            </tr>
        </thead>
        <tbody>
            <?php
                $file ='products.json';

                if (file_exists($file)) {
                    $jsonContent = file_get_contents($file);

                    $data = json_decode($jsonContent, true);

                    if ($data && count($data) > 0) {
                        $totalPrice = 0;
                        foreach ($data as $i => $product) {
                            echo "<tr>
                                    <td>". htmlspecialchars($product['product']) ."</td>
                                    <td>". htmlspecialchars($product['quant']) ."</td>
                                    <td>R$ ". number_format($product['price'], 2, ',', '.') ."</td>
                                </tr>";
                            $totalPrice = $totalPrice + ($product['quant'] * $product['price']);
                        }

                        echo "<tr><td colspan='3'>Valor total do estoque: R$". number_format($totalPrice, 2, ',', '.') ."</td></tr>";
                    } else {
                        echo "<tr><td colspan='3'>Nenhum produto cadastrado.</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='3'>Nenhum produto cadastrado.</td></tr>";
                }
            ?>
        </tbody>
    </table>
    
</body>
</html>
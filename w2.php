<?php
session_start();

// Sample product list
$products = isset($_SESSION['products']) ? $_SESSION['products'] : [
    ['id' => 1, 'name' => 'Laptop', 'description' => 'Dell XPS 13', 'price' => 876.3, 'category' => 'Electronics'],
    ['id' => 2, 'name' => 'Book', 'description' => 'PHP for Beginners', 'price' => 23.1, 'category' => 'Books'],
];

$errors = [];
$success = '';
$submittedData = ['name' => '', 'description' => '', 'price' => '', 'category' => ''];
$categories = ['Electronics', 'Books', 'Clothing', 'Toys'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $submittedData = [
        'name' => htmlspecialchars(trim($_POST['name'] ?? '')),
        'description' => htmlspecialchars(trim($_POST['description'] ?? '')),
        'price' => htmlspecialchars(trim($_POST['price'] ?? '')),
        'category' => htmlspecialchars(trim($_POST['category'] ?? '')),
    ];

    if ($submittedData['name'] === '') {
        $errors['name'] = 'Product name is required';
    }
    if ($submittedData['description'] === '') {
        $errors['description'] = 'Description is required';
    }
    if (!is_numeric($submittedData['price']) || $submittedData['price'] <= 0) {
        $errors['price'] = 'Price must be a positive number';
    }
    if (!in_array($submittedData['category'], $categories)) {
        $errors['category'] = 'Invalid category';
    }

    if (empty($errors)) {
        $newProduct = [
            'id' => end($products)['id'] + 1,
            'name' => $submittedData['name'],
            'description' => $submittedData['description'],
            'price' => number_format((float)$submittedData['price'], 2, '.', ''),
            'category' => $submittedData['category'],
        ];
        $products[] = $newProduct;
        $_SESSION['products'] = $products;
        $success = 'Product added successfully';
        $submittedData = ['name' => '', 'description' => '', 'price' => '', 'category' => ''];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2 class="mb-4">Product Inventory</h2>

    <?php if ($success): ?>
        <div class="alert alert-success"> <?= $success ?> </div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">Please fix the errors below</div>
    <?php endif; ?>

    <form method="POST" class="mb-5">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" name="name" class="form-control <?= isset($errors['name']) ? 'is-invalid' : '' ?>" value="<?= $submittedData['name'] ?>">
            <?php if (isset($errors['name'])): ?>
                <div class="invalid-feedback"> <?= $errors['name'] ?> </div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control <?= isset($errors['description']) ? 'is-invalid' : '' ?>"><?= $submittedData['description'] ?></textarea>
            <?php if (isset($errors['description'])): ?>
                <div class="invalid-feedback"> <?= $errors['description'] ?> </div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Price</label>
            <input type="text" name="price" class="form-control <?= isset($errors['price']) ? 'is-invalid' : '' ?>" value="<?= $submittedData['price'] ?>">
            <?php if (isset($errors['price'])): ?>
                <div class="invalid-feedback"> <?= $errors['price'] ?> </div>
            <?php endif; ?>
        </div>

        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category" class="form-select <?= isset($errors['category']) ? 'is-invalid' : '' ?>">
                <option value="">Select Category</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= $cat ?>" <?= $submittedData['category'] === $cat ? 'selected' : '' ?>><?= $cat ?></option>
                <?php endforeach; ?>
            </select>
            <?php if (isset($errors['category'])): ?>
                <div class="invalid-feedback"> <?= $errors['category'] ?> </div>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary">Add Product</button>
    </form>

    <h4>Product List</h4>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price ($)</th>
                <th>Category</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $product): ?>
                <tr>
                    <td><?= $product['id'] ?></td>
                    <td><?= $product['name'] ?></td>
                    <td><?= $product['description'] ?></td>
                    <td><?= $product['price'] ?></td>
                    <td><?= $product['category'] ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>

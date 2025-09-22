<?php 
require_once("./product.php");

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Products</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container my-5">
  <div class="row g-4">
    <h1>Products</h1>
    <?php foreach($products as $product): ?>
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title"><strong>Name:</strong> <?= $product->name?></h5>
          <p class="card-text"><strong>Description:</strong> <?= $product->description?></p>
          <img src="<?=$product->image?>" width="250">
          <p><strong>Price:</strong> <?= $product->price?>EGP</p>
        </div>
      </div>
    </div>
    <?php endforeach;?>
    <hr>
    <h1>Books</h1>
     <?php foreach($books as $book): ?>
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title"><strong>Name:</strong> <?= $book->name?></h5>
          <p class="card-text"><strong>Description:</strong> <?= $book->description?></p>
          <img src="<?=$book->image?>" width="300">
          <p><strong>Price:</strong> <?= $book->price?>EGP</p>
          <p><strong>Writer:</strong> <?= $book->writer?> </p>
          <p><strong>Color:</strong> <?= $book->color?> </p>
          <p><strong>Supplier:</strong> <?= $book->supplier?> </p>
          <p><strong>Publishers:</strong></p>
          <?php $publishers=$book->showAllPublishers(); ?> 
            <?php foreach($publishers as $publisher):?>
         
          <ul>
            <li><?=$publisher?></li>
          </ul>
          <?php endforeach;?>
          <strong>Random Publisher:</strong><?= $book->choosePublisher();?></p>
        </div>
      </div>
    </div>
    <?php endforeach;?>
    <hr>
    <h1>Baby Cars</h1>
    <?php foreach($babyCars as $babyCar): ?>
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title"><strong>Name:</strong> <?= $babyCar->name?></h5>
          <p class="card-text"><strong>Description:</strong> <?= $babyCar->description?></p>
          <img src="<?=$babyCar->image?>" width="300">
          <p><strong>Age:</strong> <?= $babyCar->age?></p>
          <p><strong>Weight:</strong> <?= $babyCar->weight?></p>
          <p><strong>Materials:</strong></p>
            <?php $materials=$babyCar->displayMaterials(); ?> 
            <?php foreach($materials as $material):?>
          <ul>
            <li><?=$material?></li>
          </ul>
          <?php endforeach;?>
          <p><strong>Final Price:</strong><?= $babyCar->getFinalPrice()?>EGP</p>
        </div>
      </div>
    </div>
    <?php endforeach;?>
    <hr>
    <h1>Gifts</h1>
    <?php foreach($gifts as $gift): ?>
    <div class="col-md-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h5 class="card-title"><strong>Name:</strong> <?= $gift->name?></h5>
          <p class="card-text"><strong>Description:</strong> <?= $gift->description?></p>
          <img src="<?=$gift->image?>" width="300">
          <p><strong>Final Price:</strong><?= $gift->CalcPrice()?></p>
        </div>
      </div>
    </div>
    <?php endforeach;?>
  </div>
</div>

</body>
</html>

<?php

// Par simplicitÃ© on ne valide pas l'existence du fichier
require_once CORE . '/Database.php';
require_once SRC . '/ProductDAL.php';
require_once ROOT . '/API.php';

$connexion = Database::getConnexion($dbConfig);

$search = $_GET['search'] ?? '';

if (!empty($search)) {

    $search = "%" . strtolower($search) . "%";
    $products = ProductDAL::selectByTitle($connexion, $search);

} else {

    $products = ProductDAL::selectAll($connexion);

}

// recuperation et agregation des donnees api
$apiProducts = API::getProducts();
foreach ($apiProducts as $apiProduct) {
    $products[] = [
        'id' => $apiProduct['id'],
        'title' => $apiProduct['name'],
        'description' => '',
        'image' => $apiProduct['picture'],
        'alt' => '',
        'price' => $apiProduct['price'],
        'source' => 'api'
    ];
}
?>
<!--Ligne qui contient des colonnes-Row-->
<div class="row">
    
    <?php foreach($products as $product) : ?>

    <!--Colonne-Column-->
    <div class="col-lg-4 d-flex align-items-stretch">                        
            
        <!--Carte-Card-->
        <div class="card mt-4 ">
            <img src="<?= isset($product['source']) && $product['source'] === 'api' ? API_CDN . $product['image'] : PRODUCT_IMG . '/' . $product['image'] ?>" class="card-img-top" alt="<?= $product['alt'] ?>">
                        
            <div class="card-body d-flex flex-column">
                
                <h5 class="card-title"><?= $product['title'] ?></h5>
                <p class="card-text "><?= $product['description'] ?></p>                
                <p class="card-text"><strong>Prix:</strong> <?= number_format($product['price'], 2, ',', ' ') ?> $</p>
                <?php if (IS_USER) : ?>
                <a href="" class="btn btn-primary mt-auto align-self-start">Ajouter au panier</a>
                <?php endif; ?>                
                
            </div>
        </div>
        
    </div>
    <!--Colonne-->

    <?php endforeach; ?>    

</div>
<!--Ligne--> 

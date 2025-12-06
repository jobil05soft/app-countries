<?php
defined('CONTROL') or die('INVALIDE ACCESS');

$api = new ApiComsumer();
$country = $_GET['country_name'];

if (!$country) {
    header('Location: ?route=home');
    die();
}

$result = $api->get_country($country);

// echo '<pre>';
// print_r($result[0]['languages']);
// die();
?>


<div class="container mt-5">
    <div class="d-flex">
        <div class="card p-2 shadow">
            <img src="<?= $result[0]['flags']['png'] ?>">
            <!-- <img src="assets/favicon.png"> -->
        </div>
        <div class="ms-5 align-self-center">
            <p class="display-3"><strong><?= $result[0]['name']['common'] ?></strong></p>
            <p class="p-0 m-0">Capital: </p>
            <h4 class="p-0 m-0"><?= $result[0]['capital'][0] ?></h4>
        </div>
    </div>

    <div class="row my-3">
        <div class="col">
            <p>Região: <br> <strong><?= $result[0]['region'] ?></strong></p>
            <p>Sub-região: <br> <strong><?= $result[0]['subregion'] ?></strong></p>
            <p>Polulaçao: <br> <strong><?= number_format($result[0]['population'], 0, ',', '.') ?></strong></p>
            <p>Area: <br> <strong><?= number_format($result[0]['area'], 0, ',', '.') ?></strong></p>
            <p>Linguagem: <br>
                <strong>
                    <?= isset($result[0]['languages']) ? implode(', ', $result[0]['languages']) : 'N/A' ?>
                </strong>
            </p>

            <p>Moeda: <br>
                <strong>
                    <?php
                    if (isset($result[0]['currencies']) && !empty($result[0]['currencies'])) {
                        $currency = reset($result[0]['currencies']);
                        echo ($currency['name'] ?? 'N/A') . ' - ' . ($currency['symbol'] ?? '');
                    } else {
                        echo 'N/A';
                    }
                    ?>
                </strong>
            </p>
        </div>

    </div>

    <div>
        <a href="?route=home" class="btn btn-primary px-5">Inico</a>
    </div>
</div>
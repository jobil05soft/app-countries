<?php
defined('CONTROL') or die('INVALIDE ACCESS');

$api = new ApiComsumer(); 
$countries = $api->get_all_countries();

// echo '<pre>';
// print_r($countries);
// die();

?>


<div class="container mt-5">
    <div class="row">
        <div class="col text-center">
            <h3>Países do Mundo</h3>
            <hr>
        </div>
    </div>





    <div class="row justify-contemt-center">
        <div class="col-4">
            <p>Lista dos Países</p>
            <select id="select_country" class="form-select">
                <option value="">Selecione um país</option>
                <?php foreach($countries as $country): ?>
                    <option value="<?= $country ?>"><?= $country ?></option>
                <?php endforeach; ?>
            </select>
        </div>

    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', () => {

        // country select 
        const select_country = document.querySelector("#select_country");
        select_country.addEventListener('change', () => {
            const country = select_country.value;
            window.location.href = `?route=country&country_name=${country}`;
            console.log(country);
        })
    })
</script>
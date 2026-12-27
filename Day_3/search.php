<?php

if (isset($_GET["product"])) {

    $product = trim($_GET["product"]);

    if (empty($product)) {
        echo "Please enter product name.";
    }
    else {
        echo "Searching Product: "
        . htmlspecialchars($product);
    }

}

?>
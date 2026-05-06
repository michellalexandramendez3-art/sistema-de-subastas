<?php

$data = json_decode(file_get_contents("data.json"), true);

if ($data["estado"] == "activa") {
    $data["estado"] = "finalizada";
    file_put_contents("data.json", json_encode($data));

    echo "Ganaste la subasta 🎉";
} else {
    echo "La subasta ya terminó ❌";
}
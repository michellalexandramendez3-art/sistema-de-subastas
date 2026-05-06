<?php

$data = json_decode(file_get_contents("data.json"), true);

if ($data["estado"] == "activa") {

    $ahora = time();

    if (($ahora - $data["ultimo_cambio"]) >= $data["intervalo"]) {
        $data["precio_actual"] -= $data["decremento"];

        if ($data["precio_actual"] < 0) {
            $data["precio_actual"] = 0;
        }

        $data["ultimo_cambio"] = $ahora;

        file_put_contents("data.json", json_encode($data));
    }
}

echo json_encode($data);
function cargar() {
    fetch("actualizar.php")
    .then(res => res.json())
    .then(data => {
        document.getElementById("producto").innerHTML = data.producto;
        document.getElementById("precio").innerHTML =
            data.estado === "activa" ? "$" + data.precio_actual : "FINALIZADA";
    });
}

setInterval(cargar, 1000);

function aceptar() {
    fetch("aceptar.php")
    .then(res => res.text())
    .then(msg => alert(msg));
}
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <title>GeoMaps - Mapa Didático Interativo</title>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <style>
        #map {
            height: 90vh;
            width: 100%;
            border: 1px solid #ccc;
        }
    </style>
</head>
<body>

<h2 style="text-align: center;">GeoMaps - Mapa Didático Interativo</h2>
<div id="map"></div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
    var map = L.map('map', {
    center: [0, 0],
    zoom: 2,
    minZoom: 2.5,   // impede dar muito zoom out
    maxZoom: 10   // impede dar muito zoom in
});

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors'
    }).addTo(map);

    // Carrega o arquivo JSON
    fetch('geomaps.json')
        .then(response => response.json())
        .then(data => {
            L.geoJSON(data, {
                style: function (feature) {
                    return {
                        color: "#0044cc",
                        weight: 2,
                        fillColor: "#66ccff",
                        fillOpacity: 0.6
                    };
                },
                onEachFeature: function (feature, layer) {
                    // Tenta usar 'nome', depois 'NAME_PT', depois 'NAME', e por fim 'Desconhecido'
                    let nome = feature.properties?.nome 
                            || feature.properties?.NAME_PT 
                            || feature.properties?.NAME 
                            || "Desconhecido";

                    layer.bindPopup("País: " + nome);
                }
            }).addTo(map);
        })
        .catch(error => {
            console.error("Erro ao carregar GeoJSON:", error);
        });
</script>

</body>
</html>
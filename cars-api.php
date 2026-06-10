<?php
// Postavljamo zaglavlje tako da preglednik i drugi sustavi znaju da šaljemo JSON, a ne običan HTML
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *'); // Dozvoljava drugim aplikacijama da povuku tvoje podatke

// Učitavamo lokalnu XML datoteku
$xmlFile = 'cars.xml';

if (file_exists($xmlFile)) {
    $xml = simplexml_load_file($xmlFile);
    $carsArray = [];

    // Prolazimo kroz svaki <car> element u XML-u i slažemo ga u PHP niz
    foreach ($xml->car as $car) {
        $carsArray[] = [
            'id'    => (int)$car->id,
            'name'  => (string)$car->name,
            'price' => (int)$car->price,
            'fuel'  => (string)$car->fuel
        ];
    }

    // Pretvaramo PHP niz u JSON format i ispisujemo ga na ekran
    echo json_encode($carsArray, JSON_PRETTY_PRINT);
} else {
    // Ako datoteka ne postoji, vraćamo poruku o grešci u JSON formatu
    echo json_encode(['error' => 'Data source file not found.']);
}
?>
<?php
$api_key = "f16e6d11918c4fe15392487c9427379d"; 
$grad = "Zagreb"; 

# URL za trenutno stanje
$url_now = "https://api.openweathermap.org/data/2.5/weather?q=" . urlencode($grad) . "&units=metric&mode=xml&appid=" . $api_key;
# URL za 5-dnevnu prognozu
$url_forecast = "https://api.openweathermap.org/data/2.5/forecast?q=" . urlencode($grad) . "&units=metric&mode=xml&appid=" . $api_key;

# Funkcija za cURL pozive
function dohvati_xml($url) {
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    $odgovor = curl_exec($ch);
    curl_close($ch);
    return $odgovor ? @simplexml_load_string($odgovor) : false;
}

$xml_now = dohvati_xml($url_now);
$xml_forecast = dohvati_xml($url_forecast);

print '<h1>Weather Forecast & Driving Conditions</h1>';

# --- TRENUTNO STANJE ---
if ($xml_now && isset($xml_now->temperature)) {
    $temp = round((float)$xml_now->temperature['value']);
    $desc = ucwords((string)$xml_now->weather['value']);
    $hum = (string)$xml_now->humidity['value'];
    $wind = (string)$xml_now->wind->speed['value'];

    print '
    <div style="display: flex; justify-content: center; margin-bottom: 40px;">
        <div style="background: #111; color: #fff; padding: 30px; border-radius: 8px; width: 100%; max-width: 400px; border-top: 4px solid #0066cc;">
            <div style="font-size: 14px; color: #aaa; text-transform: uppercase;">Current conditions: ' . $grad . '</div>
            <div style="font-size: 48px; font-weight: bold; margin: 15px 0;">' . $temp . ' &deg;C</div>
            <div style="font-size: 16px; color: #ccc;">
                <strong>Condition:</strong> ' . $desc . '<br>
                <strong>Wind:</strong> ' . $wind . ' m/s | <strong>Humidity:</strong> ' . $hum . '%
            </div>
        </div>
    </div>';
}

# --- PROGNOZA ZA IDUĆE DANE ---
print '<h2 style="text-align: center;">5-Day Forecast</h2>';
print '<div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 20px; margin-top: 20px; margin-bottom: 60px;">';

if ($xml_forecast) {
    $brojac = 0;
    foreach ($xml_forecast->forecast->time as $time) {
        if ($brojac % 8 == 0) {
            $datum = date("D, d. M", strtotime($time['from']));
            $t = round((float)$time->temperature['value']);
            $ico = (string)$time->symbol['var'];
            
            print '
            <div style="background: #111; color: #fff; padding: 20px; border-radius: 8px; text-align: center; width: 120px; border-top: 2px solid #0066cc;">
                <div style="font-weight: bold;">' . $datum . '</div>
                <img src="http://openweathermap.org/img/wn/' . $ico . '@2x.png" alt="icon" style="width: 50px;">
                <div style="font-size: 20px;">' . $t . '°C</div>
            </div>';
        }
        $brojac++;
    }
}
print '</div>';
?>
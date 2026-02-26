<?php
$apiKey = "K82606482488957";

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'https://api.ocr.space/parse/image');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
$post = [
    'apikey' => $apiKey,
    'language' => 'eng',
    'isOverlayRequired' => 'false',
    'detectOrientation' => 'true',
    'scale' => 'true',
    'OCREngine' => '1',
    'url' => 'https://raw.githubusercontent.com/tesseract-ocr/tessdata/main/eng.traineddata' // placeholder just to test key validity
];
curl_setopt($ch, CURLOPT_POSTFIELDS, $post);

$result = curl_exec($ch);
curl_close($ch);

echo $result;

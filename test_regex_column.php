<?php
$ocrText = "HASIL OCR MENTAH: Yang bertanda tangan di bawah ini:

Nama
Tanggal Lahir/Usia
Alamat

No. Telepon / HP

Hubungan dgn, Pasien

: Erick Wahyu Amirudin

: Surabaya, 08 Maret 2002 1 24

JL Bralang,Satu H No. 23

Tahun

1 085656629097

(Ya) Diri Sendiri | ]Suami/Istri |) Orang Tua

| JLainnya: Kakak...";

$lines = explode("\n", $ocrText);
$extractedData = [
    'signee' => [
        'name' => '',
        'age_or_dob' => '',
        'address' => '',
        'phone' => '',
        'relationship' => '',
    ]
];

$states = [];
foreach ($lines as $i => $line) {
    if (trim($line) === '') continue;
    $states[] = trim($line);
}

// 1. Array index matching for Labels vs Values
$labels = [];
$values = [];
foreach ($states as $state) {
    $lower = strtolower($state);
    if (in_array($lower, ['nama', 'tanggal lahir/usia', 'alamat', 'no. telepon / hp', 'hubungan dgn, pasien', 'hubungan dgn pasien'])) {
        $labels[] = $lower;
    } elseif (str_starts_with($state, ':') || preg_match('/^[a-zA-Z0-9,\s\.]+$/', $state)) { // looks like a value
        if ($lower !== 'hasil ocr mentah: yang bertanda tangan di bawah ini:') {
             $values[] = ltrim(trim($state), ': ');
        }
    }
}

// Map them out linearly if possible
$extractedData['signee']['name'] = isset($values[0]) ? $values[0] : '';
$extractedData['signee']['age_or_dob'] = isset($values[1]) ? $values[1] : '';
$extractedData['signee']['address'] = isset($values[2]) ? $values[2] : '';
if(isset($values[3]) && strtolower($values[3]) === 'tahun') {
     $extractedData['signee']['age_or_dob'] .= ' Tahun';
     // shift
     $extractedData['signee']['phone'] = isset($values[4]) ? $values[4] : '';
} else {
     $extractedData['signee']['phone'] = isset($values[3]) ? $values[3] : '';
}

// Clean phone (sometimes "1 085..." instead of "085...")
if (!empty($extractedData['signee']['phone']) && preg_match('/(?:1|\|)\s*(08[0-9]+)/', $extractedData['signee']['phone'], $matches)) {
    $extractedData['signee']['phone'] = $matches[1];
} elseif (preg_match('/(08[0-9]{8,})/', implode(" ", $states), $matches)) {
    $extractedData['signee']['phone'] = $matches[1];
}

// Last effort for relationship checkboxes anywhere
foreach ($states as $state) {
    if (preg_match('/(?:\(Ya\)|\[Ya\]|\[v\]|\[x\]|\[V\])\s*([^\[\|]+)/i', $state, $matches)) {
         $extractedData['signee']['relationship'] = trim($matches[1]);
    }
    if (preg_match('/Lainnya:\s*(.+)/i', $state, $matches)) {
        $rel = trim(preg_replace('/\.+/', '', $matches[1])); // Remove trailing dots
        if (!empty($rel)) {
            $extractedData['signee']['relationship'] = $rel;
        }
    }
}

// Cleanup Age/DOB artifacts like "1 24" -> "/ 24"
$extractedData['signee']['age_or_dob'] = preg_replace('/\s+1\s+(\d+)/', ' / $1', $extractedData['signee']['age_or_dob']);

print_r($extractedData);

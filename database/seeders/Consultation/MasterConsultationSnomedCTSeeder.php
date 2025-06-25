<?php

namespace Database\Seeders\Consultation;

use App\Models\Master\Consultation\MasterConsultationSnomedCT;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MasterConsultationSnomedCTSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $datas = [
            [
                "Code" => 116289008,
                "Display" => "Abdominal bloating",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Kembung"
            ],
            [
                "Code" => 398212009,
                "Display" => "Watery stool",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "BAB cair"
            ],
            [
                "Code" => 398032003,
                "Display" => "Loose stool",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "BAB lembek"
            ],
            [
                "Code" => 422587007,
                "Display" => "Nausea",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Mual"
            ],
            [
                "Code" => 16932000,
                "Display" => "Nausea and vomiting",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Mual dan muntah"
            ],
            [
                "Code" => 386661006,
                "Display" => "Fever",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Demam"
            ],
            [
                "Code" => 21522001,
                "Display" => "Abdominal pain",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Nyeri perut"
            ],
            [
                "Code" => 34095006,
                "Display" => "Dehydration",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Dehidrasi"
            ],
            [
                "Code" => 405729008,
                "Display" => "Bloody stool",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "BAB darah"
            ],
            [
                "Code" => 271864008,
                "Display" => "Mucus stool",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "BAB lendir"
            ],
            [
                "Code" => 422400008,
                "Display" => "Vomiting",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Muntah"
            ],
            [
                "Code" => 49727002,
                "Display" => "Cough",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Batuk"
            ],
            [
                "Code" => 84229001,
                "Display" => "Fatigue",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Kelelahan"
            ],
            [
                "Code" => 367391008,
                "Display" => "Malaise",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Malaise"
            ],
            [
                "Code" => 43724002,
                "Display" => "Chill",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Menggigil"
            ],
            [
                "Code" => 57676002,
                "Display" => "Arthralgia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Nyeri sendi"
            ],
            [
                "Code" => 62315008,
                "Display" => "Diarrhea",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Diare"
            ],
            [
                "Code" => 18165001,
                "Display" => "Jaundice",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Kuning"
            ],
            [
                "Code" => 25064002,
                "Display" => "Headache",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Nyeri kepala"
            ],
            [
                "Code" => 91175000,
                "Display" => "Seizure",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Kejang"
            ],
            [
                "Code" => 40917007,
                "Display" => "Clouded consciousness",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Kebingungan"
            ],
            [
                "Code" => 415690000,
                "Display" => "Sweating",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Berkeringat"
            ],
            [
                "Code" => 68962001,
                "Display" => "Muscle pain",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Nyeri otot"
            ],
            [
                "Code" => 79890006,
                "Display" => "Loss of appetite",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Hilang nafsu makan"
            ],
            [
                "Code" => 64379006,
                "Display" => "Decrease in appetite",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Penurunan nafsu makan"
            ],
            [
                "Code" => 271807003,
                "Display" => "Skin rash",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Ruam kulit"
            ],
            [
                "Code" => 249366005,
                "Display" => "Bleeding from nose",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Mimisan"
            ],
            [
                "Code" => 86276007,
                "Display" => "Bleeding gums",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Gusi berdarah"
            ],
            [
                "Code" => 424131007,
                "Display" => "Easy bruising",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Mudah memar"
            ],
            [
                "Code" => 267102003,
                "Display" => "Sore throat",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Nyeri tenggorokan"
            ],
            [
                "Code" => 50091001,
                "Display" => "Petechiae",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Petekie"
            ],
            [
                "Code" => 34436003,
                "Display" => "Hematuria",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "BAK berdarah"
            ],
            [
                "Code" => 8765009,
                "Display" => "Hematemesis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Hematemesis"
            ],
            [
                "Code" => 30233002,
                "Display" => "Swallowing painful",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Nyeri telan"
            ],
            [
                "Code" => 64531003,
                "Display" => "Nasal discharge",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Pilek"
            ],
            [
                "Code" => 443371007,
                "Display" => "Decreased level of consciousness",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Penurunan kesadaran"
            ],
            [
                "Code" => 274640006,
                "Display" => "Fever with chills",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Demam menggigil "
            ],
            [
                "Code" => 267036007,
                "Display" => "Dyspnea",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Sesak nafas "
            ],
            [
                "Code" => 271823003,
                "Display" => "Tachypnea",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Takipnea "
            ],
            [
                "Code" => 11833005,
                "Display" => "Dry cough",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Batuk kering"
            ],
            [
                "Code" => 28743005,
                "Display" => "Productive cough",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Batuk berdahak"
            ],
            [
                "Code" => 29857009,
                "Display" => "Chest pain",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Nyeri dada"
            ],
            [
                "Code" => 89362005,
                "Display" => "Weight loss",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Penurunan berat badan"
            ],
            [
                "Code" => 271795006,
                "Display" => "Malaise and fatigue",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Malaise dan kelelahan"
            ],
            [
                "Code" => 267096005,
                "Display" => "Frontal headache",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Nyeri kepala bagian depan "
            ],
            [
                "Code" => 698193000,
                "Display" => "Coating of mucous membrane of tongue",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Lidah kotor "
            ],
            [
                "Code" => 14760008,
                "Display" => "Constipation ",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Konstipasi "
            ],
            [
                "Code" => 52613005,
                "Display" => "Excessive sweating",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Keringat berlebihan "
            ],
            [
                "Code" => 301345002,
                "Display" => "Difficulty sleeping",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Sulit tidur"
            ],
            [
                "Code" => 418290006,
                "Display" => "Itching",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Gatal"
            ],
            [
                "Code" => 39575007,
                "Display" => "Urine looks dark",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Urin gelap"
            ],
            [
                "Code" => 703630003,
                "Display" => "Red eye",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Mata merah"
            ],
            [
                "Code" => 289195008,
                "Display" => "Slurred speech",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Cadel"
            ],
            [
                "Code" => 76067001,
                "Display" => "Sneezing",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Bersin"
            ],
            [
                "Code" => 68235000,
                "Display" => "Nasal congestion",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Hidung tersumbat"
            ],
            [
                "Code" => 193982009,
                "Display" => "Epiphora",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Epifora"
            ],
            [
                "Code" => 304213008,
                "Display" => "Low-grade fever",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Demam ringan"
            ],
            [
                "Code" => 44695005,
                "Display" => "Paralysis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Paralisis"
            ],
            [
                "Code" => 786837007,
                "Display" => "Tingling",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Kesemutan"
            ],
            [
                "Code" => 288509005,
                "Display" => "Burning of skin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Rasa terbakar"
            ],
            [
                "Code" => 193462001,
                "Display" => "Insomnia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Insomnia"
            ],
            [
                "Code" => 48694002,
                "Display" => "Anxiety",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Cemas"
            ],
            [
                "Code" => 44548000,
                "Display" => "Hyperactivity",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Hiperaktif"
            ],
            [
                "Code" => 24199005,
                "Display" => "Feeling agitated",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Gelisah"
            ],
            [
                "Code" => 7011001,
                "Display" => "Hallucinations",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Halusinasi"
            ],
            [
                "Code" => 399122003,
                "Display" => "Swallowing Problem",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Sulit menelan"
            ],
            [
                "Code" => 399907009,
                "Display" => "Animal bite wound",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Luka gigitan hewan"
            ],
            [
                "Code" => 3424008,
                "Display" => "Tachycardia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Takikardia"
            ],
            [
                "Code" => 271687003,
                "Display" => "Swelling of scrotum",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Skrotum bengkak"
            ],
            [
                "Code" => 267055007,
                "Display" => "Black feces",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "BAB hitam"
            ],
            [
                "Code" => 25064002,
                "Display" => "Headache ",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Sakit kepala "
            ],
            [
                "Code" => 444237009,
                "Display" => "Risk of exposure to Leptospira (situation)",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Risiko paparan Leptospirosis "
            ],
            [
                "Code" => 444397009,
                "Display" => "Exposure to Leptospira (event)",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Paparan terhadap leptospirosis"
            ],
            [
                "Code" => 55300003,
                "Display" => "Cramp",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Kram"
            ],
            [
                "Code" => 45007003,
                "Display" => "Low blood pressure",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Tekanan darah rendah "
            ],
            [
                "Code" => 18425006,
                "Display" => "Passage of rice water stools (finding) |",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Feses seperti cucian beras"
            ],
            [
                "Code" => 224960004,
                "Display" => "Tired",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Lelah"
            ],
            [
                "Code" => 161882006,
                "Display" => "Stiff neck",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Kaku leher"
            ],
            [
                "Code" => 214264003,
                "Display" => "Lethargy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Letargi"
            ],
            [
                "Code" => 95629002,
                "Display" => "Excessive crying of newborn",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Tangis berlebihan pada bayi baru lahir"
            ],
            [
                "Code" => 288980000,
                "Display" => "Difficulty sucking",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Kesulitan saat menyusu"
            ],
            [
                "Code" => 40739000,
                "Display" => "Dysphagia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Nyeri telan"
            ],
            [
                "Code" => 419045004,
                "Display" => "Loss of consciousness",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Penurunan kesadaran "
            ],
            [
                "Code" => 44169009,
                "Display" => "Anosmia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Anosmia (kehilangan penciuman) "
            ],
            [
                "Code" => 36955009,
                "Display" => "Augesia ",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Augesia (kehilangan pengecapan) "
            ],
            [
                "Code" => 840546002,
                "Display" => "Exposure to severe acute respiratory syndrome coronavirus 2 (event)",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Paparan COVID-19 "
            ],
            [
                "Code" => 267023007,
                "Display" => "Excessive eating - polyphagia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Polifagia"
            ],
            [
                "Code" => 28442001,
                "Display" => "Polyuria",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Poliuria"
            ],
            [
                "Code" => 17173007,
                "Display" => "Excessive thirst",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Polidipsi"
            ],
            [
                "Code" => 13791008,
                "Display" => "Asthenia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Lemah"
            ],
            [
                "Code" => 62507009,
                "Display" => "Pins and needles",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Kesemutan"
            ],
            [
                "Code" => 111516008,
                "Display" => "Blurring of visual image",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Mata kabur"
            ],
            [
                "Code" => 67882000,
                "Display" => "Pruritus of vulva",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Pruritus vulvae"
            ],
            [
                "Code" => 789507005,
                "Display" => "Delayed healing of wound",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Luka sulit sembuh"
            ],
            [
                "Code" => 66857006,
                "Display" => "Hemoptysis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Batuk darah"
            ],
            [
                "Code" => 42984000,
                "Display" => "Night sweats",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Keringat malam"
            ],
            [
                "Code" => 248268002,
                "Display" => "Tires quickly",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Mudah lelah"
            ],
            [
                "Code" => 20022000,
                "Display" => "Hemiparesis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Hemiparesis"
            ],
            [
                "Code" => 50582007,
                "Display" => "Hemiplegia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Hemiplegi"
            ],
            [
                "Code" => 14686007,
                "Display" => "Hemianesthesia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Hemianesthesi"
            ],
            [
                "Code" => 87486003,
                "Display" => "Aphasia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Afasia"
            ],
            [
                "Code" => 20262006,
                "Display" => "Ataxia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Ataksia"
            ],
            [
                "Code" => 399153001,
                "Display" => "Vertigo",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Vertigo"
            ],
            [
                "Code" => 24982008,
                "Display" => "Diplopia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Diplopia (Penglihatan ganda)"
            ],
            [
                "Code" => 77674003,
                "Display" => "Hemianopia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Hemianopsia"
            ],
            [
                "Code" => 267095009,
                "Display" => "Speech problem",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Gangguan bicara"
            ],
            [
                "Code" => 78691002,
                "Display" => "Staggering gait",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Jalan sempoyongan"
            ],
            [
                "Code" => 12184005,
                "Display" => "Visual field defect",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Gangguan lapang pandang"
            ],
            [
                "Code" => 83547004,
                "Display" => "Cold sweat",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Keringat dingin"
            ],
            [
                "Code" => 1209208002,
                "Display" => "Pale Face",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Wajah pucat"
            ],
            [
                "Code" => 79922009,
                "Display" => "Epigastric pain",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Nyeri epigastrium"
            ],
            [
                "Code" => 473434003,
                "Display" => "Pain in chin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Nyeri dagu"
            ],
            [
                "Code" => 81680005,
                "Display" => "Neck pain",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Nyeri leher"
            ],
            [
                "Code" => 53057004,
                "Display" => "Hand pain",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Nyeri tangan"
            ],
            [
                "Code" => 161891005,
                "Display" => "Backache",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Nyeri punggung"
            ],
            [
                "Code" => 80313002,
                "Display" => "Palpitations",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Palpitasi"
            ],
            [
                "Code" => 404640003,
                "Display" => "Dizziness",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Pusing"
            ],
            [
                "Code" => 271594007,
                "Display" => "Syncope",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Pingsan"
            ],
            [
                "Code" => 386813002,
                "Display" => "Abnormal breathing",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Gangguan napas"
            ],
            [
                "Code" => 49650001,
                "Display" => "Dysuria",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Nyeri saat BAK"
            ],
            [
                "Code" => 139394000,
                "Display" => "Nocturia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Nokturia"
            ],
            [
                "Code" => 162053006,
                "Display" => "Suprapubic pain",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Nyeri suprapubik"
            ],
            [
                "Code" => 279039007,
                "Display" => "Low back pain",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Nyeri pinggang"
            ],
            [
                "Code" => 102830001,
                "Display" => "Renal angle tenderness",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Nyeri pada sudut kostovertebra"
            ],
            [
                "Code" => 249279003,
                "Display" => "Must strain to pass urine",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Mengejan saat BAK"
            ],
            [
                "Code" => 162128006,
                "Display" => "Poor stream of urine",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Pancaran urin mengecil"
            ],
            [
                "Code" => 14302001,
                "Display" => "Amenorrhea",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Haid terhenti"
            ],
            [
                "Code" => 51885006,
                "Display" => "Morning sickness",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Mual muntah pagi hari"
            ],
            [
                "Code" => 248132003,
                "Display" => "Craving for food or drink",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Ngidam"
            ],
            [
                "Code" => 372283008,
                "Display" => "Large breast",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Pembesaran Payudara"
            ],
            [
                "Code" => 60862001,
                "Display" => "Tinnitus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Telinga mendenging"
            ],
            [
                "Code" => 7973008,
                "Display" => "Abnormal vision",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Gangguan pengelihatan"
            ],
            [
                "Code" => 24184005,
                "Display" => "Elevated blood pressure",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Kenaikan tekanan darah"
            ],
            [
                "Code" => 50960005,
                "Display" => "Hemorrhage",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Perdarahan"
            ],
            [
                "Code" => 309737007,
                "Display" => "Abdominal pain in pregnancy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Nyeri perut pada kehamilan"
            ],
            [
                "Code" => 271939006,
                "Display" => "Vaginal discharge",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Keluar cairan dari vagina"
            ],
            [
                "Code" => 47821001,
                "Display" => "Postpartum hemorrhage",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Perdarahan setelah melahirkan"
            ],
            [
                "Code" => 246975001,
                "Display" => "Scleral icterus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Mata kuning"
            ],
            [
                "Code" => 225549006,
                "Display" => "Yellow skin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Kulit kuning"
            ],
            [
                "Code" => 88746009,
                "Display" => "Black urine",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Warna urine seperti teh"
            ],
            [
                "Code" => 70396004,
                "Display" => "Acholic stool",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Tinja seperti dempul"
            ],
            [
                "Code" => 409668002,
                "Display" => "Photophobia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Fotophobia"
            ],
            [
                "Code" => 442672001,
                "Display" => "Swelling",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Pembengkakan"
            ],
            [
                "Code" => 247508004,
                "Display" => "White nails",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Kuku putih"
            ],
            [
                "Code" => 22253000,
                "Display" => "Pain",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Nyeri"
            ],
            [
                "Code" => 38671000119103,
                "Display" => "Abnormal urination",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Gangguan BAK"
            ],
            [
                "Code" => 300848003,
                "Display" => "Mass of body structure",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Benjolan"
            ],
            [
                "Code" => 249473004,
                "Display" => "Altered appetite",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Perubahan nafsu makan"
            ],
            [
                "Code" => 275258002,
                "Display" => "Breast changes",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Perubahan bentuk payudara"
            ],
            [
                "Code" => 278528006,
                "Display" => "Facial swelling",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Pembengkakan wajah"
            ],
            [
                "Code" => 26079004,
                "Display" => "Tremor",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Tremor"
            ],
            [
                "Code" => 62476001,
                "Display" => "Disorientated",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Disorientasi"
            ],
            [
                "Code" => 257552002,
                "Display" => "Inflammation",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Peradangan"
            ],
            [
                "Code" => 420103007,
                "Display" => "Watery eye",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Mata berair"
            ],
            [
                "Code" => 45352006,
                "Display" => "Spasm",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Spasme"
            ],
            [
                "Code" => 271782001,
                "Display" => "Drowsy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "Mudah mengantuk"
            ],
            [
                "Code" => 718403007,
                "Display" => "Decreased urine output",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "BAK sedikit"
            ],
            [
                "Code" => "275556002",
                "Display" => "A/B cover need - dentistry",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "267006003",
                "Display" => "A/B cover need - surg./dentist",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275557006",
                "Display" => "A/B cover need - surgery",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "394698008",
                "Display" => "Birth history",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473388009",
                "Display" => "Born at home",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "169818001",
                "Display" => "Born before arrival",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "444966004",
                "Display" => "Born before arrival of midwife",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "445087001",
                "Display" => "Born before arrival to hospital",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "407613009",
                "Display" => "Born by breech delivery",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "394699000",
                "Display" => "Born by cesarean section",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "395682006",
                "Display" => "Born by elective cesarean section",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "407615002",
                "Display" => "Born by emergency cesarean section",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "395681004",
                "Display" => "Born by forceps delivery",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "395683001",
                "Display" => "Born by normal vaginal delivery",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "407614003",
                "Display" => "Born by ventouse delivery",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473389001",
                "Display" => "Born in ambulance",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "103011000119106",
                "Display" => "Coronary arteriosclerosis in patient with history of previous myocardial infarction",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1187607009",
                "Display" => "Deserted from military service",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473137000",
                "Display" => "Disability absent",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1187608004",
                "Display" => "Dishonorably discharged from military service",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1187605001",
                "Display" => "Exposed to combat during military service",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1187612005",
                "Display" => "Failed military service training",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "162271007",
                "Display" => "Felt faint",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "709462001",
                "Display" => "Fetal exposure to alcohol",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "710570008",
                "Display" => "Fetal exposure to angiotensin converting enzyme inhibitor agent",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "789377005",
                "Display" => "Fetal exposure to anticonvulsant",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "711456004",
                "Display" => "Fetal exposure to drug",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "781699006",
                "Display" => "Fetal exposure to methamphetamine",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "709426002",
                "Display" => "Fetal exposure to toxin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "440706004",
                "Display" => "Full renal function recovered",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161542005",
                "Display" => "H/O lower GIT neoplasm",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161432005",
                "Display" => "H/O Malignant melanoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161541003",
                "Display" => "H/O upper GIT neoplasm",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161513002",
                "Display" => "H/O ventricular fibrillation",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161747002",
                "Display" => "H/O=>1 miscarriage",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161748007",
                "Display" => "H/O=>2 miscarriages",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161749004",
                "Display" => "H/O=>3 miscarriages",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161750004",
                "Display" => "H/O=>4 miscarriages",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161751000",
                "Display" => "H/O=>5 miscarriages",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161752007",
                "Display" => "H/O=>6 miscarriages",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161533003",
                "Display" => "H/O=>abdominal hernia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "267016006",
                "Display" => "H/O=>abnormal uterine bleeding",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "309635005",
                "Display" => "H/O=>Admission in last year for diabetes foot problem",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161466001",
                "Display" => "H/O=>alcoholism",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "390933006",
                "Display" => "H/O=>amblyopia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161780009",
                "Display" => "H/O=>amenorrhea",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161456009",
                "Display" => "H/O=>anemia - iron deficient",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "308066006",
                "Display" => "H/O=>Angina in last year",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161504004",
                "Display" => "H/O=>angina pectoris",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "609550002",
                "Display" => "H/O=>angiotensin converting enzyme inhibitor pseudoallergy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161471008",
                "Display" => "H/O=>anorexia nervosa",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161470009",
                "Display" => "H/O=>anxiety state",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161514008",
                "Display" => "H/O=>aortic aneurysm",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161532008",
                "Display" => "H/O=>appendicitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275554004",
                "Display" => "H/O=>arthritis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161635002",
                "Display" => "H/O=>asbestos exposure",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161527007",
                "Display" => "H/O=>asthma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "312442005",
                "Display" => "H/O=>atrial fibrillation",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161474000",
                "Display" => "H/O=>attempted suicide",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161570007",
                "Display" => "H/O=>back problem",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "267000009",
                "Display" => "H/O=>biliary disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "12481000132103",
                "Display" => "H/O=>biological substance allergy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161580006",
                "Display" => "H/O=>birth trauma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "266992002",
                "Display" => "H/O=>blood disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275540007",
                "Display" => "H/O=>brain disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161797003",
                "Display" => "H/O=>breast problem",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275528007",
                "Display" => "H/O=>bronchitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275903009",
                "Display" => "H/O=>carcinoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161573009",
                "Display" => "H/O=>cardiac anomaly",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161692001",
                "Display" => "H/O=>cardiac pacemaker in situ",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "266995000",
                "Display" => "H/O=>cardiovascular disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161489009",
                "Display" => "H/O=>cataract",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161423008",
                "Display" => "H/O=>chickenpox",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161496006",
                "Display" => "H/O=>chronic ear infection",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161563007",
                "Display" => "H/O=>chronic skin ulcer",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161575002",
                "Display" => "H/O=>cleft lip",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161574003",
                "Display" => "H/O=>cleft palate",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "266993007",
                "Display" => "H/O=>CNS disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161460007",
                "Display" => "H/O=>coagulation defect",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "266999006",
                "Display" => "H/O=>colitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161572004",
                "Display" => "H/O=>congenital anomaly",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161491001",
                "Display" => "H/O=>corneal ulcer",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "314550003",
                "Display" => "H/O=>deliberate self harm",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161465002",
                "Display" => "H/O=>dementia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161469008",
                "Display" => "H/O=>depression",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161445009",
                "Display" => "H/O=>diabetes mellitus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "413178000",
                "Display" => "H/O=>diphtheria",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "135879003",
                "Display" => "H/O=>dislocated shoulder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "312850006",
                "Display" => "H/O=>Disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275547005",
                "Display" => "H/O=>duodenal ulcer",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161796007",
                "Display" => "H/O=>dyspareunia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161494009",
                "Display" => "H/O=>ear disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161806007",
                "Display" => "H/O=>eclampsia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161763005",
                "Display" => "H/O=>ectopic pregnancy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161561009",
                "Display" => "H/O=>eczema",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275545002",
                "Display" => "H/O=>embolism",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161479005",
                "Display" => "H/O=>encephalitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "266990005",
                "Display" => "H/O=>endocrine disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161480008",
                "Display" => "H/O=>epilepsy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "390839009",
                "Display" => "H/O=>facial injury",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "394705009",
                "Display" => "H/O=>febrile convulsions",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "726625000",
                "Display" => "H/O=>first degree perineal laceration",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "391095006",
                "Display" => "H/O=>fracture",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "391092009",
                "Display" => "H/O=>fragility fracture",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "267015005",
                "Display" => "H/O=>full term delivery",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275550008",
                "Display" => "H/O=>gallbladder disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "407637009",
                "Display" => "H/O=>gallstones",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275548000",
                "Display" => "H/O=>gastric ulcer",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "266997008",
                "Display" => "H/O=>gastrointestinal disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "267018007",
                "Display" => "H/O=>genital prolapse",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161488001",
                "Display" => "H/O=>glaucoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161451004",
                "Display" => "H/O=>gout",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161524000",
                "Display" => "H/O=>hay fever",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161587009",
                "Display" => "H/O=>head injury",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161497002",
                "Display" => "H/O=>hearing problem",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275544003",
                "Display" => "H/O=>heart disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161505003",
                "Display" => "H/O=>heart failure",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "309634009",
                "Display" => "H/O=>Heart failure in last year",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "391093004",
                "Display" => "H/O=>hip fracture",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161501007",
                "Display" => "H/O=>hypertension",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161442007",
                "Display" => "H/O=>hyperthyroidism",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161443002",
                "Display" => "H/O=>hypothyroidism",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161413004",
                "Display" => "H/O=>infectious disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161798008",
                "Display" => "H/O=>infertility - female",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161556007",
                "Display" => "H/O=>infertility - male",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161586000",
                "Display" => "H/O=>injury",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161787007",
                "Display" => "H/O=>inter-menstrual bleeding",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "310479003",
                "Display" => "H/O=>iritis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161636001",
                "Display" => "H/O=>isocyanate exposure",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161536006",
                "Display" => "H/O=>jaundice",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275552000",
                "Display" => "H/O=>kidney disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161547004",
                "Display" => "H/O=>kidney infection",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275555003",
                "Display" => "H/O=>knee problem",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161535005",
                "Display" => "H/O=>liver disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161700006",
                "Display" => "H/O=>machine dependence",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161554005",
                "Display" => "H/O=>male genital disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "266987004",
                "Display" => "H/O=>malignant neoplasm",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "400998002",
                "Display" => "H/O=>manic depressive disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161419000",
                "Display" => "H/O=>measles",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161478002",
                "Display" => "H/O=>meningitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161782001",
                "Display" => "H/O=>menorrhagia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161779006",
                "Display" => "H/O=>menstrual disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "266991009",
                "Display" => "H/O=>metabolic disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161481007",
                "Display" => "H/O=>migraine",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161744009",
                "Display" => "H/O=>miscarriage",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161614004",
                "Display" => "H/O=>multiple allergies",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161420006",
                "Display" => "H/O=>mumps",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "267004000",
                "Display" => "H/O=>musculoskeletal disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161503005",
                "Display" => "H/O=>myocardial infarct at greater than 60",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161502000",
                "Display" => "H/O=>myocardial infarct at less than 60",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "308065005",
                "Display" => "H/O=>Myocardial infarction in last year",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275905002",
                "Display" => "H/O=>myocardial problem",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275542004",
                "Display" => "H/O=>Ménière's disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "413141003",
                "Display" => "H/O=>needle stick injury",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275904003",
                "Display" => "H/O=>neoplasm",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161546008",
                "Display" => "H/O=>nephritis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161611007",
                "Display" => "H/O=>non-drug allergy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161449003",
                "Display" => "H/O=>nutritional disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161453001",
                "Display" => "H/O=>obesity",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161772002",
                "Display" => "H/O=>oral contraceptive usage",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161568003",
                "Display" => "H/O=>osteoarthritis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275531008",
                "Display" => "H/O=>pacemaker in situ",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "267017002",
                "Display" => "H/O=>pelvic infection",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "266998003",
                "Display" => "H/O=>peptic ulcer",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161583008",
                "Display" => "H/O=>perinatal convulsion",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161579008",
                "Display" => "H/O=>perinatal problem",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161422003",
                "Display" => "H/O=>pertussis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "413154005",
                "Display" => "H/O=>phlebitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161525004",
                "Display" => "H/O=>pneumonia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161528002",
                "Display" => "H/O=>pneumothorax",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161589007",
                "Display" => "H/O=>poisoning",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161415006",
                "Display" => "H/O=>poliomyelitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161781008",
                "Display" => "H/O=>polymenorrhea",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161786003",
                "Display" => "H/O=>postcoital bleeding",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161788002",
                "Display" => "H/O=>postmenopausal bleeding",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "726623007",
                "Display" => "H/O=>postpartum psychosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "271903000",
                "Display" => "H/O=>pregnancy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161765003",
                "Display" => "H/O=>premature delivery",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "733899004",
                "Display" => "H/O=>previous baby with fetal growth restriction",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275907005",
                "Display" => "H/O=>procidentia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161810005",
                "Display" => "H/O=>prolonged labor",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161555006",
                "Display" => "H/O=>prostatism",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161562002",
                "Display" => "H/O=>psoriasis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161464003",
                "Display" => "H/O=>psychiatric disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161472001",
                "Display" => "H/O=>psychological trauma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161512007",
                "Display" => "H/O=>pulmonary embolus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161461006",
                "Display" => "H/O=>purpura",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161633009",
                "Display" => "H/O=>radiation exposure",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161450003",
                "Display" => "H/O=>raised blood lipids",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "407586004",
                "Display" => "H/O=>recreational drug use",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161549001",
                "Display" => "H/O=>recurrent cystitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161656000",
                "Display" => "H/O=>regular medication",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "390867000",
                "Display" => "H/O=>repeated overdose",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161701005",
                "Display" => "H/O=>respirator dependence",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161523006",
                "Display" => "H/O=>respiratory disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161487006",
                "Display" => "H/O=>retinal detachment",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161500008",
                "Display" => "H/O=>rheumatic fever",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161567008",
                "Display" => "H/O=>rheumatoid arthritis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161632004",
                "Display" => "H/O=>risk factor",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161421005",
                "Display" => "H/O=>rubella",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161417003",
                "Display" => "H/O=>scarlatina",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161468000",
                "Display" => "H/O=>schizophrenia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161807003",
                "Display" => "H/O=>severe pre-eclampsia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "267003006",
                "Display" => "H/O=>sexual function problem",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161775000",
                "Display" => "H/O=>sheath usage",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "267005004",
                "Display" => "H/O=>significant knee disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161560005",
                "Display" => "H/O=>skin disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "726597008",
                "Display" => "H/O=>spontaneous onset of labor",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161743003",
                "Display" => "H/O=>stillbirth",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161794005",
                "Display" => "H/O=>stress incontinence",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "308067002",
                "Display" => "H/O=>Stroke in last year",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "266996004",
                "Display" => "H/O=>thromboembolism",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275546001",
                "Display" => "H/O=>thrombosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275536003",
                "Display" => "H/O=>thyroid disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "308068007",
                "Display" => "H/O=>Treatment for ischemic heart disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161482000",
                "Display" => "H/O=>trigeminal neuralgia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161414005",
                "Display" => "H/O=>tuberculosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275549008",
                "Display" => "H/O=>ulcerative colitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161551002",
                "Display" => "H/O=>urethral stricture",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161576001",
                "Display" => "H/O=>urinary anomaly",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "267002001",
                "Display" => "H/O=>urinary disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161548009",
                "Display" => "H/O=>urinary stone",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "726596004",
                "Display" => "H/O=>uterine inversion",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161509009",
                "Display" => "H/O=>varicose veins",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "391094005",
                "Display" => "H/O=>vertebral fracture",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275543009",
                "Display" => "H/O=>vertigo",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161424002",
                "Display" => "H/O=>viral illness",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161490000",
                "Display" => "H/O=>visual disturbance",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275553005",
                "Display" => "H/O:male sex function problem",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275571003",
                "Display" => "H/O:sexual problem - female",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "270891002",
                "Display" => "Had a collapse",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "228393009",
                "Display" => "Has never injected drugs",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "228368007",
                "Display" => "Has never misused drugs",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "439720003",
                "Display" => "Has never shared drug injection equipment",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161638000",
                "Display" => "Hepatitis B Occupational risk",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "439956007",
                "Display" => "History of abnormal cervical Papanicolaou smear",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "313214000",
                "Display" => "History of abuse",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1.69155E+16",
                "Display" => "History of acalculous cholecystitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "138381000119101",
                "Display" => "History of acoustic neuroma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "690711000119103",
                "Display" => "History of acquired spondylolisthesis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "48811000119106",
                "Display" => "History of acromegaly",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1361000119104",
                "Display" => "History of actinic keratosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473114006",
                "Display" => "History of active tuberculosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "157533041000119108",
                "Display" => "History of acute angle closure glaucoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16360861000119103",
                "Display" => "History of acute febrile mucocutaneous lymph node syndrome",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "400347211000119102",
                "Display" => "History of acute leukemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "472959005",
                "Display" => "History of acute lower respiratory tract infection",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "676112841000119101",
                "Display" => "History of acute lymphoid leukemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "79081000119100",
                "Display" => "History of acute myeloid leukemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "137971000119104",
                "Display" => "History of acute renal failure",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16775141000119108",
                "Display" => "History of acute respiratory failure",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "285721000119104",
                "Display" => "History of acute ST segment elevation myocardial infarction",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429047008",
                "Display" => "History of adenomatous polyp of colon",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "691201000119100",
                "Display" => "History of adrenal adenoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16093531000119101",
                "Display" => "History of adult obesity",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "94671000119102",
                "Display" => "History of adult respiratory distress syndrome",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "414371008",
                "Display" => "History of agoraphobia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "371434005",
                "Display" => "History of alcohol abuse",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1141000161108",
                "Display" => "History of alcohol withdrawal syndrome",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16912131000119107",
                "Display" => "History of alcoholic hepatitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "13016361000119101",
                "Display" => "History of amaurosis fugax",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16688121000119106",
                "Display" => "History of anal intraepithelial neoplasia III",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "10839421000119104",
                "Display" => "History of anaphylaxis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275538002",
                "Display" => "History of anemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161457000",
                "Display" => "History of anemia vitamin B12 deficient",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "397942001",
                "Display" => "History of anesthesia problem",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "432250006",
                "Display" => "History of aneurysm",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "789474004",
                "Display" => "History of aneurysm of artery of trunk",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "433845004",
                "Display" => "History of aneurysm of iliac artery",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "789475003",
                "Display" => "History of aneurysm of peripheral artery",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16542721000119108",
                "Display" => "History of anoxic brain injury",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161804005",
                "Display" => "History of antepartum hemorrhage",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1.60937E+16",
                "Display" => "History of anterior ischemic optic neuropathy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "440700005",
                "Display" => "History of aortoiliac atherosclerosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429208004",
                "Display" => "History of aplastic anemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16833281000119106",
                "Display" => "History of arterial thrombosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "472975008",
                "Display" => "History of arteritis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "10824251000119108",
                "Display" => "History of artery embolism",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "154081000119108",
                "Display" => "History of aspiration pneumonia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429258006",
                "Display" => "History of aspirin exacerbated respiratory disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "73831000119109",
                "Display" => "History of astrocytoma of brain",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "432218001",
                "Display" => "History of asymptomatic human immunodeficiency virus infection",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428448003",
                "Display" => "History of atopy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428076002",
                "Display" => "History of atrial flutter",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "328001000119104",
                "Display" => "History of atrial myxoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473390005",
                "Display" => "History of attempted weight loss",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "28271000087107",
                "Display" => "History of attention deficit hyperactivity disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "143491000119100",
                "Display" => "History of atypical hyperplasia of breast",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1351000119101",
                "Display" => "History of atypical nevus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "472968007",
                "Display" => "History of autoimmune disorder of endocrine system",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429217004",
                "Display" => "History of autoimmune hemolytic anemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "699032000",
                "Display" => "History of awareness under general anesthesia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "427846005",
                "Display" => "History of B-cell lymphoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "119981000119101",
                "Display" => "History of bacterial infection",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16093611000119107",
                "Display" => "History of Barrett's esophagus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "69411000119107",
                "Display" => "History of basal cell carcinoma of eyelid",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161473006",
                "Display" => "History of behavior problem",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "288391000119107",
                "Display" => "History of being a victim of child physical abuse",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "772993004",
                "Display" => "History of being in foster care",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161769009",
                "Display" => "History of being infant bottle fed",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "134481000119104",
                "Display" => "History of being under immunized",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "288371000119106",
                "Display" => "History of being victim of child abuse",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161483005",
                "Display" => "History of Bell's palsy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "11003051000119102",
                "Display" => "History of benign carcinoid neoplasm",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "59651000119104",
                "Display" => "History of benign carcinoid neoplasm of gastrointestinal tract",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "347941000119102",
                "Display" => "History of benign meningioma of brain",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1099381000119109",
                "Display" => "History of benign neoplasm of bone",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428323002",
                "Display" => "History of benign neoplasm of brain",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "122421000119106",
                "Display" => "History of benign neoplasm of larynx",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "10743431000119102",
                "Display" => "History of benign neoplasm of salivary gland",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "15647821000119106",
                "Display" => "History of benign neoplasm of small intestine",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "144101000119103",
                "Display" => "History of benign neoplasm of spinal cord",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16094781000119108",
                "Display" => "History of benign phyllodes neoplasm of breast",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "144811000119109",
                "Display" => "History of benign schwannoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1.68482E+16",
                "Display" => "History of bilateral lung non-small cell carcinoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16848021000119108",
                "Display" => "History of bilateral primary malignant neoplasm of kidneys",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16848261000119105",
                "Display" => "History of bilateral primary malignant neoplasm of lungs",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16847741000119103",
                "Display" => "History of bilateral primary malignant neoplasm of ovaries",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16848501000119106",
                "Display" => "History of bilateral primary malignant neoplasm of testes",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16848381000119105",
                "Display" => "History of bilateral primary malignant neoplasm of ureters",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161581005",
                "Display" => "History of birth asphyxia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "289917002",
                "Display" => "History of bladder neoplasm",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "7831000175106",
                "Display" => "History of blood transfusion reaction",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "328021000119108",
                "Display" => "History of bowel obstruction",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "690461000119106",
                "Display" => "History of bradycardia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "427902001",
                "Display" => "History of branch retinal vein occlusion",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473123009",
                "Display" => "History of bronchiolitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "126151000119107",
                "Display" => "History of bulimia nervosa",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "12147341000119108",
                "Display" => "History of burn",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429025008",
                "Display" => "History of calculus of kidney",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1099291000119102",
                "Display" => "History of cancer metastatic to bone",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1098971000119104",
                "Display" => "History of cancer metastatic to brain",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1098951000119108",
                "Display" => "History of cancer metastatic to liver",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1098961000119105",
                "Display" => "History of cancer metastatic to lung",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1098931000119102",
                "Display" => "History of cancer metastatic to lymph nodes",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1098941000119106",
                "Display" => "History of cancer metastatic to skin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "73771000119104",
                "Display" => "History of cancer of ampulla of duodenum",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "88831000119109",
                "Display" => "History of cancer of floor of mouth",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "73751000119108",
                "Display" => "History of cancer of gall bladder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "73891000119108",
                "Display" => "History of cancer of unknown primary site",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "73801000119102",
                "Display" => "History of cancer of urethra",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "11001921000119108",
                "Display" => "History of carcinoma in situ of breast",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "10738811000119103",
                "Display" => "History of carcinoma in situ of uterine cervix",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "690651000119106",
                "Display" => "History of carcinoma in situ of vulva",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1204366000",
                "Display" => "History of carcinoma of duodenum",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1204445009",
                "Display" => "History of carcinoma of lip",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1204365001",
                "Display" => "History of carcinoma of pancreas",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1204448006",
                "Display" => "History of carcinoma of rectosigmoid junction",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1204447001",
                "Display" => "History of carcinoma of stomach",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1186911009",
                "Display" => "History of carcinoma of tongue",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "672291000119107",
                "Display" => "History of carcinosarcoma of ovary",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "672281000119109",
                "Display" => "History of carcinosarcoma of uterus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429007001",
                "Display" => "History of cardiac arrest",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "131471000119104",
                "Display" => "History of cardiac arrhythmia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429235008",
                "Display" => "History of cardioembolic stroke",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "690491000119104",
                "Display" => "History of cardiomyopathy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "789642001",
                "Display" => "History of carotid artery stenosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "144931000119108",
                "Display" => "History of carotid body neoplasm",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "472962008",
                "Display" => "History of cellulitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "472966006",
                "Display" => "History of cellulitis of skin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "10691841000119107",
                "Display" => "History of central serous retinopathy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "690051000119100",
                "Display" => "History of cerebellar stroke",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16845421000119109",
                "Display" => "History of cerebral aneurysm",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428267002",
                "Display" => "History of cerebral hemorrhage",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275526006",
                "Display" => "History of cerebrovascular accident",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16896891000119106",
                "Display" => "History of cerebrovascular accident due to ischemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "699429007",
                "Display" => "History of cerebrovascular accident in last eight weeks",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "440140008",
                "Display" => "History of cerebrovascular accident with residual deficit",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429993008",
                "Display" => "History of cerebrovascular accident without residual deficits",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "308064009",
                "Display" => "History of cerebrovascular disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16089411000119109",
                "Display" => "History of chest pain",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "288411000119107",
                "Display" => "History of child sexual abuse",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "43991000119102",
                "Display" => "History of childhood obesity",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "472954000",
                "Display" => "History of chlamydial infection",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "73711000119107",
                "Display" => "History of cholangiocarcinoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16216781000119107",
                "Display" => "History of cholestasis in pregnancy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428978004",
                "Display" => "History of choriocarcinoma of placenta",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16098821000119109",
                "Display" => "History of choroiditis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "713031009",
                "Display" => "History of chronic dissection of thoracic aorta",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "414415007",
                "Display" => "History of chronic lung disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "63581000119104",
                "Display" => "History of chronic lymphocytic leukemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "270473001",
                "Display" => "History of chronic obstructive airway disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "472953006",
                "Display" => "History of chronic renal impairment",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "441547007",
                "Display" => "History of chronic urinary tract infection",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "430545008",
                "Display" => "History of claudication",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "97121000119101",
                "Display" => "History of closed head injury",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16775181000119103",
                "Display" => "History of coma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "10995991000119109",
                "Display" => "History of combat and operational stress reaction",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429286003",
                "Display" => "History of combination internal cardiac defibrillator and pacemaker",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1156096005",
                "Display" => "History of complication occurring during labor and delivery",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1156097001",
                "Display" => "History of complication of puerperium",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "15663121000119104",
                "Display" => "History of concussion injury of brain",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "125731000119107",
                "Display" => "History of congenital absence of germinal epithelium of testes",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "125771000119105",
                "Display" => "History of congenital adrenal hyperplasia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275529004",
                "Display" => "History of congenital disease of hip",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161577005",
                "Display" => "History of congenital dislocation of hip",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "108281000119102",
                "Display" => "History of congenital hypospadias",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "709046002",
                "Display" => "History of congenital vascular malformation",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161774001",
                "Display" => "History of contraceptive cap usage",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "420209000",
                "Display" => "History of contraceptive usage",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "681341000119108",
                "Display" => "History of cornea graft failure",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "15647891000119108",
                "Display" => "History of corneal erosion",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "441484007",
                "Display" => "History of craniopharyngioma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "112561000119108",
                "Display" => "History of Crohns disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "49071000119104",
                "Display" => "History of Cushing disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "49081000119101",
                "Display" => "History of Cushing syndrome",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "126731000119100",
                "Display" => "History of cystic dilatation of duct of bulbourethral gland",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161508001",
                "Display" => "History of deep vein thrombosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "439124004",
                "Display" => "History of deliberate self neglect",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16535771000119101",
                "Display" => "History of delirium",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "32271000119102",
                "Display" => "History of delivery of macrosomal infant",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1260014004",
                "Display" => "History of dental trauma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "472970003",
                "Display" => "History of diabetes mellitus type 1",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "472969004",
                "Display" => "History of diabetes mellitus type 2",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1.09958E+16",
                "Display" => "History of diabetic foot ulcer",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "433874008",
                "Display" => "History of diabetic peripheral angiopathy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "441638006",
                "Display" => "History of Diamond-Blackfan anemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473107009",
                "Display" => "History of difficult fitting of intrauterine contraceptive device",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "427958009",
                "Display" => "History of difficult intubation",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "766035009",
                "Display" => "History of difficult venous access",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "472961001",
                "Display" => "History of disorder of connective tissue",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "736726000",
                "Display" => "History of disorder of digestive system",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "895699003",
                "Display" => "History of disorder of eye proper",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "895701003",
                "Display" => "History of disorder of eye region",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "472956003",
                "Display" => "History of disorder of soft tissue",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "180301000119102",
                "Display" => "History of disorder of vision",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "690481000119102",
                "Display" => "History of dissection of carotid artery",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "720810005",
                "Display" => "History of dissection of external carotid artery",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "720729008",
                "Display" => "History of dissection of internal carotid artery",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "88701000119109",
                "Display" => "History of disseminated malignant neoplasm",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "118361000119100",
                "Display" => "History of diverticulitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429746005",
                "Display" => "History of domestic abuse",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "720428004",
                "Display" => "History of domestic emotional abuse",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "720411002",
                "Display" => "History of domestic physical abuse",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "293611000119101",
                "Display" => "History of domestic physical abuse of adult",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "720741001",
                "Display" => "History of domestic sexual abuse",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "412732008",
                "Display" => "History of domestic violence",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "371435006",
                "Display" => "History of drug abuse",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "118501000119105",
                "Display" => "History of drug-induced anaphylaxis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "88811000119104",
                "Display" => "History of ductal carcinoma in situ of breast",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161783006",
                "Display" => "History of dysmenorrhea",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16916101000119104",
                "Display" => "History of dysphagia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "472967002",
                "Display" => "History of dysplasia of cervix",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "142471000119105",
                "Display" => "History of dysplasia of vulva",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1099001000119103",
                "Display" => "History of dysthymia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "126131000119101",
                "Display" => "History of eating disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16896851000119101",
                "Display" => "History of embolic cerebrovascular accident",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "141831000119101",
                "Display" => "History of embolic stroke with deficits",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "118971000119107",
                "Display" => "History of embolic stroke without deficits",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "15628411000119103",
                "Display" => "History of emergence delirium",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "313217007",
                "Display" => "History of emotional abuse",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428287001",
                "Display" => "History of endocarditis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "130591000119108",
                "Display" => "History of endometrial hyperplasia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "115451000119100",
                "Display" => "History of endophthalmitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "73851000119103",
                "Display" => "History of ependymoma of brain",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429010008",
                "Display" => "History of epidural hematoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "15912951000119101",
                "Display" => "History of episcleritis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16089091000119106",
                "Display" => "History of esophageal ulcer",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16093661000119105",
                "Display" => "History of esophageal varices",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "691491000119105",
                "Display" => "History of esophagitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429023001",
                "Display" => "History of Ewings sarcoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "736060002",
                "Display" => "History of exposure to diethylstilbestrol in utero",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "109201000119100",
                "Display" => "History of exposure to fenfluramine",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "11018891000119108",
                "Display" => "History of exposure to hazardous bodily fluids",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "442029006",
                "Display" => "History of exposure to lead",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "705133000",
                "Display" => "History of exposure to occupational risk factor",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "699009004",
                "Display" => "History of exposure to second hand smoke",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "762296001",
                "Display" => "History of exposure to tobacco smoke in perinatal period",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16880891000119105",
                "Display" => "History of exudative age-related macular degeneration",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16880931000119102",
                "Display" => "History of eyelid ptosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16093761000119102",
                "Display" => "History of facial palsy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428942009",
                "Display" => "History of fall",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "441586006",
                "Display" => "History of Fanconi anemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "125781000119108",
                "Display" => "History of febrile urinary tract infection",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "715477006",
                "Display" => "History of female genital mutilation",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "763017007",
                "Display" => "History of female infertility due to tubal factor",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428064002",
                "Display" => "History of follicular adenocarcinoma of thyroid",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "762616007",
                "Display" => "History of food allergy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "762615006",
                "Display" => "History of food hypersensitivity",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "725942003",
                "Display" => "History of fourth degree perineal laceration",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "137761000119107",
                "Display" => "History of fracture of hip due to traumatic event",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16300891000119109",
                "Display" => "History of fracture of orbit",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1.68295E+16",
                "Display" => "History of gangrenous disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "691501000119103",
                "Display" => "History of gastritis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "70861000119106",
                "Display" => "History of gastroesophageal reflux disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275551007",
                "Display" => "History of gastrointestinal bleed",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "140731000119101",
                "Display" => "History of gastrointestinal stromal tumor",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16089211000119108",
                "Display" => "History of gastrojejunal ulcer",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16279601000119105",
                "Display" => "History of gastroschisis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "59601000119103",
                "Display" => "History of germ cell tumor",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "472971004",
                "Display" => "History of gestational diabetes mellitus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "709881001",
                "Display" => "History of gestational hypertension",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "736725001",
                "Display" => "History of gestational trophoblastic disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "328201000119109",
                "Display" => "History of giant cell arteritis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "407553003",
                "Display" => "History of glandular fever",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16775641000119102",
                "Display" => "History of glaucoma suspect",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "73841000119100",
                "Display" => "History of glioma of brainstem",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "137871000119109",
                "Display" => "History of Graves' disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "128731000119101",
                "Display" => "History of Guillain Barre syndrome",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "271902005",
                "Display" => "History of gynecological disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "93931000119108",
                "Display" => "History of Haemophilus influenzae type b infection",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "425978000",
                "Display" => "History of headache",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428900007",
                "Display" => "History of headache after dural puncture",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "472955004",
                "Display" => "History of hearing loss",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "117871000119101",
                "Display" => "History of heart block",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "70561000119109",
                "Display" => "History of heartburn",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "15627741000119108",
                "Display" => "History of Helicobacter pylori infection",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161538007",
                "Display" => "History of hematemesis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161550001",
                "Display" => "History of hematuria",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "726513006",
                "Display" => "History of hemolysis-elevated liver enzymes-low platelet count syndrome",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161458005",
                "Display" => "History of hemolytic anemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161582003",
                "Display" => "History of hemolytic disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428951001",
                "Display" => "History of hemorrhage into ventricle of brain",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "141811000119106",
                "Display" => "History of hemorrhagic cerebrovascular accident with residual deficit",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "118961000119101",
                "Display" => "History of hemorrhagic cerebrovascular accident without residual deficits",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "140701000119108",
                "Display" => "History of hemorrhagic stroke with hemiparesis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "140711000119106",
                "Display" => "History of hemorrhagic stroke with hemiplegia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16851191000119103",
                "Display" => "History of hemorrhoid",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428030001",
                "Display" => "History of hepatitis A",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429721005",
                "Display" => "History of hepatitis B",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "59851000119103",
                "Display" => "History of hepatitis B conferring immunity",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "93871000119101",
                "Display" => "History of hepatitis C",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "49101000119108",
                "Display" => "History of hepatoblastoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "49111000119106",
                "Display" => "History of hepatocellular carcinoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1.64755E+16",
                "Display" => "History of herpes simplex keratitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "681221000119108",
                "Display" => "History of herpes zoster",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "137741000119108",
                "Display" => "History of hip stress fracture",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "49121000119104",
                "Display" => "History of histiocytosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "93911000119103",
                "Display" => "History of histoplasmosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473068004",
                "Display" => "History of Hodgkin lymphoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "309636006",
                "Display" => "History of hospital admission in last year for hyperglycemic disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "293201000119102",
                "Display" => "History of human papilloma virus infection",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "12618061000119101",
                "Display" => "History of hydronephrosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429406003",
                "Display" => "History of hyperaldosteronism",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "414416008",
                "Display" => "History of hypercholesterolemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "97681000119106",
                "Display" => "History of hypercoagulable state",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "15627801000119104",
                "Display" => "History of hyphema",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "125711000119102",
                "Display" => "History of hypospermatogenesis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "472960000",
                "Display" => "History of hypotension",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16235071000119108",
                "Display" => "History of idiopathic intracranial hypertension",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "107921000119107",
                "Display" => "History of immune disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "441511006",
                "Display" => "History of immune thrombocytopenia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "472973001",
                "Display" => "History of immunodeficiency disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428934008",
                "Display" => "History of inactive tuberculosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "725954003",
                "Display" => "History of induced onset of labor",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "10624491000119108",
                "Display" => "History of infection due to vancomycin resistant enterococcus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16915501000119102",
                "Display" => "History of infection following procedure",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "441576005",
                "Display" => "History of infectious disease of central nervous system",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "763016003",
                "Display" => "History of infertility due to endometriosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "608844008",
                "Display" => "History of inflammatory bowel disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "789775004",
                "Display" => "History of influenza",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "699010009",
                "Display" => "History of inhalant intoxication",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16535651000119101",
                "Display" => "History of injury of eye region",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "102191000119109",
                "Display" => "History of injury of globe of eye",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16916751000119101",
                "Display" => "History of injury of tendon",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16864911000119103",
                "Display" => "History of intracranial hemorrhage",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16216731000119106",
                "Display" => "History of intrauterine fetal death",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16464661000119103",
                "Display" => "History of intravenous drug abuse",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "48901000119103",
                "Display" => "History of invasive malignant neoplasm of breast",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "350351000119100",
                "Display" => "History of inverted papilloma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "427762006",
                "Display" => "History of iron deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "70871000119100",
                "Display" => "History of irritable bowel syndrome",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "141821000119104",
                "Display" => "History of ischemic cerebrovascular accident with residual deficit",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1099621000119102",
                "Display" => "History of ischemic colitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "141281000119101",
                "Display" => "History of ischemic stroke without residual deficits",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161773007",
                "Display" => "History of IUCD (intrauterine contraceptive device) usage",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428292004",
                "Display" => "History of Kaposi's sarcoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "99051000119101",
                "Display" => "History of lacunar cerebrovascular accident",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "927778271000119101",
                "Display" => "History of langerhans cell histiocytosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "360679851000119101",
                "Display" => "History of large bowel obstruction",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16410191000119105",
                "Display" => "History of laryngospasm",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161436008",
                "Display" => "History of leukemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16900351000119101",
                "Display" => "History of lipoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "137401000119102",
                "Display" => "History of listeria meningitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "726001007",
                "Display" => "History of live birth",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "143481000119103",
                "Display" => "History of lobular carcinoma in situ",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "37251000119108",
                "Display" => "History of low birth weight",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "128131000119102",
                "Display" => "History of low birth weight status, 2-2.5kg",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "128161000119105",
                "Display" => "History of low birth weight status, less than 500 grams",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "116351000119103",
                "Display" => "History of lower extremity skin ulcer",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "293771000119100",
                "Display" => "History of lower gastrointestinal bleed",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429423007",
                "Display" => "History of Lyme disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429125006",
                "Display" => "History of lymphadenopathy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473058009",
                "Display" => "History of lymphoid leukemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "152451000119104",
                "Display" => "History of lymphosarcoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16535401000119102",
                "Display" => "History of macular degeneration",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161416007",
                "Display" => "History of malaria",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429031006",
                "Display" => "History of male erectile disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "139621000119101",
                "Display" => "History of malignant ameloblastoma of mandible",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428053000",
                "Display" => "History of malignant basal cell neoplasm of skin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "10995411000119108",
                "Display" => "History of malignant carcinoid tumor of bronchus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "286771000119106",
                "Display" => "History of malignant carcinoid tumor of colon",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "10987721000119102",
                "Display" => "History of malignant carcinoid tumor of kidney",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "286791000119107",
                "Display" => "History of malignant carcinoid tumor of rectum",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "286781000119109",
                "Display" => "History of malignant carcinoid tumor of small intestine",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "10987961000119105",
                "Display" => "History of malignant carcinoid tumor of stomach",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "10981821000119103",
                "Display" => "History of malignant carcinoid tumor of thymus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "122571000119106",
                "Display" => "History of malignant cutaneous T-cell lymphoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "139281000119104",
                "Display" => "History of malignant germ cell neoplasm of mediastinum",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "141951000119104",
                "Display" => "History of malignant germ cell neoplasm of ovary",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "139271000119102",
                "Display" => "History of malignant germ cell neoplasm of testis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "699005005",
                "Display" => "History of malignant hematologic neoplasm",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429014004",
                "Display" => "History of malignant lymphoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "115561000119102",
                "Display" => "History of malignant melanoma of eye",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "321000119108",
                "Display" => "History of malignant melanoma of the skin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "48951000119104",
                "Display" => "History of malignant meningeal neoplasm",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "347931000119106",
                "Display" => "History of malignant meningioma of meninges of brain",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429144004",
                "Display" => "History of malignant mesothelioma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "432007009",
                "Display" => "History of malignant mesothelioma of pleura",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "698298001",
                "Display" => "History of malignant neoplasm of adrenal gland",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "112071000119105",
                "Display" => "History of malignant neoplasm of anus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "73781000119101",
                "Display" => "History of malignant neoplasm of appendix",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "415086001",
                "Display" => "History of malignant neoplasm of bladder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429247002",
                "Display" => "History of malignant neoplasm of bone",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473059001",
                "Display" => "History of malignant neoplasm of brain",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429087003",
                "Display" => "History of malignant neoplasm of breast",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "415077006",
                "Display" => "History of malignant neoplasm of bronchus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429484003",
                "Display" => "History of malignant neoplasm of cervix",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429699009",
                "Display" => "History of malignant neoplasm of colon",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "51271000112100",
                "Display" => "History of malignant neoplasm of colon and/or rectum",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "73791000119103",
                "Display" => "History of malignant neoplasm of common bile duct",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "10995641000119109",
                "Display" => "History of malignant neoplasm of digestive organ",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "139611000119108",
                "Display" => "History of malignant neoplasm of duodenum",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "415078001",
                "Display" => "History of malignant neoplasm of ear, nose AND/OR throat",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "431572009",
                "Display" => "History of malignant neoplasm of endocrine gland",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429089000",
                "Display" => "History of malignant neoplasm of endometrium",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429357003",
                "Display" => "History of malignant neoplasm of epididymis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429410000",
                "Display" => "History of malignant neoplasm of esophagus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "10995681000119104",
                "Display" => "History of malignant neoplasm of external ear",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "152891000119106",
                "Display" => "History of malignant neoplasm of eye",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "124361000119101",
                "Display" => "History of malignant neoplasm of fallopian tube",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "415079009",
                "Display" => "History of malignant neoplasm of female genital organ",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "415080007",
                "Display" => "History of malignant neoplasm of gastrointestinal tract",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "88851000119103",
                "Display" => "History of malignant neoplasm of gum",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "431573004",
                "Display" => "History of malignant neoplasm of head and/or neck",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "73721000119100",
                "Display" => "History of malignant neoplasm of hypopharynx",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "415081006",
                "Display" => "History of malignant neoplasm of kidney",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473064002",
                "Display" => "History of malignant neoplasm of larynx",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1.09399E+16",
                "Display" => "History of malignant neoplasm of lip",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473067009",
                "Display" => "History of malignant neoplasm of liver",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "415082004",
                "Display" => "History of malignant neoplasm of lung",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "415083009",
                "Display" => "History of malignant neoplasm of male genital organ",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428117004",
                "Display" => "History of malignant neoplasm of mediastinum",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "10981871000119102",
                "Display" => "History of malignant neoplasm of middle ear",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "10981911000119104",
                "Display" => "History of malignant neoplasm of nasal cavity",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "73731000119102",
                "Display" => "History of malignant neoplasm of nasopharynx",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "434193002",
                "Display" => "History of malignant neoplasm of neck",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "431691000",
                "Display" => "History of malignant neoplasm of nervous system",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473063008",
                "Display" => "History of malignant neoplasm of oral cavity",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429090009",
                "Display" => "History of malignant neoplasm of ovary",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "73761000119105",
                "Display" => "History of malignant neoplasm of pancreas",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "691371000119102",
                "Display" => "History of malignant neoplasm of parotid gland",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428880006",
                "Display" => "History of malignant neoplasm of penis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "88591000119105",
                "Display" => "History of malignant neoplasm of peritoneum",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "85851000119107",
                "Display" => "History of malignant neoplasm of pharynx",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429355006",
                "Display" => "History of malignant neoplasm of pleura",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428262008",
                "Display" => "History of malignant neoplasm of prostate",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429084005",
                "Display" => "History of malignant neoplasm of rectum",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "700239008",
                "Display" => "History of malignant neoplasm of renal pelvis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "88621000119107",
                "Display" => "History of malignant neoplasm of retroperitoneum",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "73741000119106",
                "Display" => "History of malignant neoplasm of salivary gland",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429050006",
                "Display" => "History of malignant neoplasm of skin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "443895001",
                "Display" => "History of malignant neoplasm of skin excluding melanoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428833003",
                "Display" => "History of malignant neoplasm of small bowel",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "432327003",
                "Display" => "History of malignant neoplasm of spinal cord",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473061005",
                "Display" => "History of malignant neoplasm of stomach",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473066000",
                "Display" => "History of malignant neoplasm of testis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428878000",
                "Display" => "History of malignant neoplasm of thoracic cavity structure",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "427918007",
                "Display" => "History of malignant neoplasm of thymus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429254008",
                "Display" => "History of malignant neoplasm of thyroid",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429409005",
                "Display" => "History of malignant neoplasm of tongue",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "88801000119102",
                "Display" => "History of malignant neoplasm of tonsil",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "415085002",
                "Display" => "History of malignant neoplasm of trachea",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429444007",
                "Display" => "History of malignant neoplasm of ureter",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "415087005",
                "Display" => "History of malignant neoplasm of urinary system",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428944005",
                "Display" => "History of malignant neoplasm of uterine adnexa",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428941002",
                "Display" => "History of malignant neoplasm of uterine body",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "427844008",
                "Display" => "History of malignant neoplasm of vagina",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429635001",
                "Display" => "History of malignant neoplasm of vulva",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1.60948E+16",
                "Display" => "History of malignant phyllodes neoplasm of breast",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "472972006",
                "Display" => "History of maturity onset diabetes mellitus in young",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429016002",
                "Display" => "History of medullary carcinoma of thyroid",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "73861000119101",
                "Display" => "History of medulloblastoma of brain",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1251000119106",
                "Display" => "History of melanoma in situ of skin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161539004",
                "Display" => "History of melena",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "112101000119101",
                "Display" => "History of meningioma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "138141000119108",
                "Display" => "History of merkel cell carcinoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "709313000",
                "Display" => "History of methicillin resistant Staphylococcus aureus infection",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473111003",
                "Display" => "History of microalbuminuria",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "608837004",
                "Display" => "History of migraine with aura",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1187601005",
                "Display" => "History of military deployment",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16216821000119102",
                "Display" => "History of molar pregnancy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1290891000000109",
                "Display" => "History of monkeypox",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "427920005",
                "Display" => "History of monocytic leukemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429124005",
                "Display" => "History of mood disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "120481000119109",
                "Display" => "History of multiple myeloma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16524291000119105",
                "Display" => "History of myalgia caused by statin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "681291000119105",
                "Display" => "History of mycosis fungoides",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "152861000119104",
                "Display" => "History of myeloid leukemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "399211009",
                "Display" => "History of myocardial infarction",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "387785661000119105",
                "Display" => "History of myocardial infarction due to atherothrombotic coronary artery disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "776219771000119107",
                "Display" => "History of myocardial infarction due to demand ischemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "461000119108",
                "Display" => "History of myocardial infarction in last eight weeks",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "681211000119101",
                "Display" => "History of myocarditis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1204446005",
                "Display" => "History of nasopharyngeal carcinoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "82991000119104",
                "Display" => "History of negative cervical Papanicolaou smear performed within last 12 months",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "414372001",
                "Display" => "History of neonatal abstinence syndrome",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "11012931000119103",
                "Display" => "History of neoplasm of low malignant potential behavior of ovary",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "49201000119104",
                "Display" => "History of neoplasm of pituitary gland",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "10982181000119101",
                "Display" => "History of neoplasm of uncertain behavior",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429105007",
                "Display" => "History of nephroblastoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "90171000119101",
                "Display" => "History of nephrotic syndrome",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "32451000119107",
                "Display" => "History of nervous system disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "432745001",
                "Display" => "History of neuroblastoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "442414004",
                "Display" => "History of neurodevelopmental disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "134461000119108",
                "Display" => "History of neuroendocrine malignant neoplasm",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "49191000119102",
                "Display" => "History of neutropenia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "142881000119105",
                "Display" => "History of nocturnal hypoglycemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "85881000119100",
                "Display" => "History of non central nervous system primitive neuroectodermal tumor",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428046009",
                "Display" => "History of non-Hodgkins lymphoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429226001",
                "Display" => "History of non-small cell malignant neoplasm of lung",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "698593009",
                "Display" => "History of non-ST segment elevation myocardial infarction",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473057004",
                "Display" => "History of noncompliance with medication regimen",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16890921000119104",
                "Display" => "History of nonproliferative diabetic retinopathy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "690071000119109",
                "Display" => "History of nontraumatic ruptured cerebral aneurysm",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "427956008",
                "Display" => "History of normal menopause",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "715200006",
                "Display" => "History of novel psychoactive substance misuse",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "80541000119104",
                "Display" => "History of nutritional deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16535531000119108",
                "Display" => "History of nystagmus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16279641000119107",
                "Display" => "History of occlusion of branch retinal artery",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "432160005",
                "Display" => "History of occlusion of central retinal artery",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "432006000",
                "Display" => "History of occlusion of central retinal vein",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "431310008",
                "Display" => "History of occlusion of cerebral artery",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "433807000",
                "Display" => "History of occlusion of cerebral artery without cerebral infarction",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "430301009",
                "Display" => "History of occlusive disease of artery of lower extremity",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "430305000",
                "Display" => "History of occlusive disease of artery of upper extremity",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16540531000119103",
                "Display" => "History of ocular zoster",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1099061000119102",
                "Display" => "History of odontogenic keratocyst",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "106821000119101",
                "Display" => "History of oligodendroglioma of brain",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "97131000119103",
                "Display" => "History of open head injury",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16535321000119101",
                "Display" => "History of optic atrophy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "13016271000119104",
                "Display" => "History of optic neuritis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473108004",
                "Display" => "History of osteomyelitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473442002",
                "Display" => "History of osteopenia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473337006",
                "Display" => "History of osteopenia resolved",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473120007",
                "Display" => "History of osteoporosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473342003",
                "Display" => "History of osteoporosis resolved",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "139461000119109",
                "Display" => "History of osteoporotic fracture",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428052005",
                "Display" => "History of osteosarcoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "934589301000119108",
                "Display" => "History of otitis externa",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "427836008",
                "Display" => "History of otitis media",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "142021000119102",
                "Display" => "History of Paget disease of vulva",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "143351000119104",
                "Display" => "History of Paget's disease of breast",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "789064006",
                "Display" => "History of pain at rest due to peripheral vascular disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "472957007",
                "Display" => "History of pain of multiple joints",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473122004",
                "Display" => "History of palpitations",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "85921000119107",
                "Display" => "History of pancreatitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429255009",
                "Display" => "History of papillary adenocarcinoma of thyroid",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "10988171000119101",
                "Display" => "History of parasitic disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "97531000119106",
                "Display" => "History of parietal cerebrovascular accident",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "131461000119105",
                "Display" => "History of paroxysmal atrial tachycardia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "285731000119101",
                "Display" => "History of paroxysmal supraventricular tachycardia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "98241000119103",
                "Display" => "History of partial adherence to treatment",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "123361000119104",
                "Display" => "History of pathological fracture",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "137771000119101",
                "Display" => "History of pathological hip fracture",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "137751000119105",
                "Display" => "History of pathological vertebral fracture",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "771412001",
                "Display" => "History of pelvic inflammatory disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "293581000119108",
                "Display" => "History of penis injury",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "350391000119105",
                "Display" => "History of perforated tympanic membrane",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "285741000119105",
                "Display" => "History of pericarditis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161584002",
                "Display" => "History of perinatal cerebral irritability",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "15758941000119102",
                "Display" => "History of perineal laceration",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "431545001",
                "Display" => "History of peripheral arterial occlusive disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "789544005",
                "Display" => "History of peripheral ischemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473109007",
                "Display" => "History of peripheral vascular disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "439589003",
                "Display" => "History of peritonsillar abscess",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "49221000119108",
                "Display" => "History of pheochromocytoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "313215004",
                "Display" => "History of physical abuse",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "691191000119103",
                "Display" => "History of pituitary adenoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "725950007",
                "Display" => "History of placenta accreta",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "725924008",
                "Display" => "History of placenta previa",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "789776003",
                "Display" => "History of placental abruption",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1881000119103",
                "Display" => "History of plasmacytoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "10743471000119104",
                "Display" => "History of pleomorphic adenoma of salivary gland",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "700236001",
                "Display" => "History of pleural effusion",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "93961000119100",
                "Display" => "History of pneumococcal infection",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473113000",
                "Display" => "History of polymyalgia rheumatica",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428283002",
                "Display" => "History of polyp of colon",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "735934008",
                "Display" => "History of poor personal hygiene",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "59701000119109",
                "Display" => "History of portal hypertension",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428608003",
                "Display" => "History of positive Toxoplasma gondii antibody",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16409881000119106",
                "Display" => "History of posterior ischemic optic neuropathy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16615741000119105",
                "Display" => "History of posterior vitreous detachment",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16916061000119102",
                "Display" => "History of postpartum gestational hypertension",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161809000",
                "Display" => "History of postpartum hemorrhage",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "105651000119100",
                "Display" => "History of pre-eclampsia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "15011000119104",
                "Display" => "History of pregnancy loss in non-pregnant woman",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1156099003",
                "Display" => "History of pregnancy with abnormal glucose tolerance test",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "713651007",
                "Display" => "History of pregnancy with abortive outcome",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1156101005",
                "Display" => "History of pregnancy with normal glucose tolerance test",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "441493008",
                "Display" => "History of premature labor",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "138091000119101",
                "Display" => "History of prematurity",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "421711004",
                "Display" => "History of pressure injury",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "108951000119100",
                "Display" => "History of preterm premature rupture of membranes",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "789395008",
                "Display" => "History of primary cutaneous lymphoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "49231000119106",
                "Display" => "History of primary hyperparathyroidism",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16848701000119101",
                "Display" => "History of primary malignant neoplasm of anterior wall of urinary bladder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16894981000119106",
                "Display" => "History of primary malignant neoplasm of base of tongue",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16848781000119109",
                "Display" => "History of primary malignant neoplasm of dome of urinary bladder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1321000119109",
                "Display" => "History of primary malignant neoplasm of larynx",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16848901000119103",
                "Display" => "History of primary malignant neoplasm of lateral wall of urinary bladder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16847981000119105",
                "Display" => "History of primary malignant neoplasm of left kidney",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16848061000119103",
                "Display" => "History of primary malignant neoplasm of left lung",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1.68477E+16",
                "Display" => "History of primary malignant neoplasm of left ovary",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16848421000119101",
                "Display" => "History of primary malignant neoplasm of left testis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1.68483E+16",
                "Display" => "History of primary malignant neoplasm of left ureter",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16848941000119101",
                "Display" => "History of primary malignant neoplasm of neck of urinary bladder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1311000119102",
                "Display" => "History of primary malignant neoplasm of oropharynx",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16848861000119109",
                "Display" => "History of primary malignant neoplasm of posterior wall of urinary bladder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16847821000119103",
                "Display" => "History of primary malignant neoplasm of right kidney",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1.68481E+16",
                "Display" => "History of primary malignant neoplasm of right lung",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16847781000119108",
                "Display" => "History of primary malignant neoplasm of right ovary",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16848461000119106",
                "Display" => "History of primary malignant neoplasm of right testis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16848301000119102",
                "Display" => "History of primary malignant neoplasm of right ureter",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "765378003",
                "Display" => "History of primary malignant neoplasm of skin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1301000119100",
                "Display" => "History of primary malignant neoplasm of testis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1.6849E+16",
                "Display" => "History of primary malignant neoplasm of trigone of urinary bladder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16848821000119104",
                "Display" => "History of primary malignant neoplasm of urachus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16848741000119104",
                "Display" => "History of primary malignant neoplasm of ureteric orifice",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16848181000119108",
                "Display" => "History of primary non-small cell carcinoma of left lung",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16848141000119103",
                "Display" => "History of primary non-small cell carcinoma of right lung",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "619792361000119102",
                "Display" => "History of primary small cell carcinoma of lung",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1.68479E+16",
                "Display" => "History of primary transitional cell carcinoma of left kidney",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16847901000119102",
                "Display" => "History of primary transitional cell carcinoma of right kidney",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "699029003",
                "Display" => "History of primitive neuroectodermal tumor",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "49241000119102",
                "Display" => "History of prolactinoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16890881000119106",
                "Display" => "History of proliferative retinopathy due to diabetes mellitus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "125791000119106",
                "Display" => "History of prostatic cyst",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "10988211000119104",
                "Display" => "History of prostatic dysplasia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "681201000119104",
                "Display" => "History of prostatitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473110002",
                "Display" => "History of proteinuria",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "59711000119107",
                "Display" => "History of pseudoaneurysm",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "10761511000119101",
                "Display" => "History of pulmonary embolism on long-term anticoagulation therapy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16089131000119108",
                "Display" => "History of pyloric channel ulcer",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473089008",
                "Display" => "History of recent air travel",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473087005",
                "Display" => "History of recent cruise travel",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16885661000119108",
                "Display" => "History of rectal bleeding",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16089171000119106",
                "Display" => "History of rectal ulcer",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "10987871000119109",
                "Display" => "History of rectosigmoid junction cancer",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "141911000119100",
                "Display" => "History of recurrent deep vein thrombosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429716007",
                "Display" => "History of recurrent dislocation of hip joint prosthesis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473062003",
                "Display" => "History of recurrent malignant neoplasm of breast",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "699015004",
                "Display" => "History of recurrent pneumonia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "439142009",
                "Display" => "History of recurrent tonsillitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473116008",
                "Display" => "History of recurrent urinary tract infection",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161792009",
                "Display" => "History of recurrent vaginal discharge",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "414417004",
                "Display" => "History of renal failure",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "73901000119107",
                "Display" => "History of renal insufficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "725948004",
                "Display" => "History of retained placenta",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "108521000119103",
                "Display" => "History of reticulosarcoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "13016311000119104",
                "Display" => "History of retinal edema",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1.65354E+16",
                "Display" => "History of retinal hemorrhage",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16535611000119102",
                "Display" => "History of retinitis pigmentosa",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "97641000119101",
                "Display" => "History of retinoblastoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16519911000119101",
                "Display" => "History of retinopathy of prematurity",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16524331000119104",
                "Display" => "History of rhabdomyolysis due to statin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "73881000119105",
                "Display" => "History of rhabdomyosarcoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428309004",
                "Display" => "History of RhD negative",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1156098006",
                "Display" => "History of Rhesus isoimmunization affecting pregnancy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16916791000119106",
                "Display" => "History of rupture of Achilles tendon",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "292508471000119105",
                "Display" => "History of SARS-CoV-2",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16475431000119103",
                "Display" => "History of Schatzkis ring",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "138741000119107",
                "Display" => "History of sebaceous adenoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "138731000119103",
                "Display" => "History of sebaceous carcinoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "725943008",
                "Display" => "History of second degree perineal laceration",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "136611000119100",
                "Display" => "History of sepsis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "112031000119107",
                "Display" => "History of severe nausea and vomiting following administration of anesthetic agent",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "141961000119102",
                "Display" => "History of sex cord stromal tumor of ovary",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "313216003",
                "Display" => "History of sexual abuse",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "34441000087108",
                "Display" => "History of sexual behavior with high risk of exposure to communicable disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "275881005",
                "Display" => "History of sexually transmitted disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1208622001",
                "Display" => "History of short umbilical cord",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "816150000",
                "Display" => "History of shoulder dystocia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "117881000119103",
                "Display" => "History of sick sinus syndrome",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "441482006",
                "Display" => "History of sickle cell anemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "703151001",
                "Display" => "History of single seizure",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "152711000119105",
                "Display" => "History of skin and/or subcutaneous tissue disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "420697001",
                "Display" => "History of skin ulcer",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "772995006",
                "Display" => "History of sleeping out",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "311030311000119106",
                "Display" => "History of small bowel obstruction",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "59801000119102",
                "Display" => "History of small vessel disease due to diabetes mellitus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "49291000119105",
                "Display" => "History of soft tissue sarcoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "432220003",
                "Display" => "History of spinal cord infarct",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "60681000119105",
                "Display" => "History of spinal cord injury",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "441494002",
                "Display" => "History of splenomegaly",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "69551000119109",
                "Display" => "History of squamous cell carcinoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "97631000119105",
                "Display" => "History of squamous cell carcinoma in situ",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429024007",
                "Display" => "History of squamous cell carcinoma of skin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "430168009",
                "Display" => "History of stable aneurysm of abdominal aorta",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16535691000119106",
                "Display" => "History of strabismus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "123351000119101",
                "Display" => "History of stress fracture",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16915451000119104",
                "Display" => "History of stricture of esophagus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "143341000119101",
                "Display" => "History of stromal sarcoma of endometrium",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161515009",
                "Display" => "History of subarachnoid hemorrhage",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428275008",
                "Display" => "History of subdural hematoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "371422002",
                "Display" => "History of substance abuse",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1254976004",
                "Display" => "History of substance dependency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "36511000119106",
                "Display" => "History of suspected exposure to biological agent",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428340006",
                "Display" => "History of sustained ventricular fibrillation",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429046004",
                "Display" => "History of sustained ventricular tachycardia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "674191000119109",
                "Display" => "History of syncope",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1087151000119108",
                "Display" => "History of syphilis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428984001",
                "Display" => "History of tear of retina",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "427040000",
                "Display" => "History of testicular disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "725941005",
                "Display" => "History of third degree perineal laceration",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "59721000119100",
                "Display" => "History of thoracoabdominal aortic aneurysm",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "439627005",
                "Display" => "History of threatening violent behavior toward others",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "49341000119108",
                "Display" => "History of thrombocytopenia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428904003",
                "Display" => "History of thromboembolism of vein",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "441882000",
                "Display" => "History of thrombophilia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "430080003",
                "Display" => "History of thrombophlebitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "118951000119103",
                "Display" => "History of thrombotic stroke without residual deficits",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "85931000119105",
                "Display" => "History of tobacco use in remission less than 12 months",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "472958002",
                "Display" => "History of tonsillitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "690731000119108",
                "Display" => "History of torsades de pointe caused by drug",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1098861000119103",
                "Display" => "History of torsades type ventricular tachycardia due to prolonged QT interval",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "109211000119102",
                "Display" => "History of toxic inhalation exposure",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "143591000119101",
                "Display" => "History of toxoplasmosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "59641000119101",
                "Display" => "History of tracheoesophageal fistula",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161511000",
                "Display" => "History of transient ischemic attack",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "140221000119109",
                "Display" => "History of transient ischemic attack due to embolism",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "140491000119105",
                "Display" => "History of transitional cell carcinoma of kidney",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "88611000119100",
                "Display" => "History of traumatic brain injury",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "137731000119104",
                "Display" => "History of traumatic vertebral fracture",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "34451000087106",
                "Display" => "History of travel with high risk of exposure to communicable disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "94001000119104",
                "Display" => "History of typhoid",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "99021000119109",
                "Display" => "History of undescended testes",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "312489007",
                "Display" => "History of upper gastrointestinal tract hemorrhage",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "137961000119105",
                "Display" => "History of ureteral obstruction",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "125701000119100",
                "Display" => "History of urethral cyst",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "125981000119105",
                "Display" => "History of urethral parameatal cyst",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "125961000119101",
                "Display" => "History of urethrocutaneous fistula",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1201000119107",
                "Display" => "History of urinary tract infection",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "11012891000119106",
                "Display" => "History of urticaria",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473093002",
                "Display" => "History of use of depot contraception",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473099003",
                "Display" => "History of use of hormone releasing intrauterine device contraception",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473103008",
                "Display" => "History of use of postcoital contraception",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473102003",
                "Display" => "History of use of progestogen only oral contraceptive",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473096005",
                "Display" => "History of use of symptothermal method of contraception",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473097001",
                "Display" => "History of use of withdrawal method of contraception",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "783680006",
                "Display" => "History of uterine laceration",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16098861000119104",
                "Display" => "History of uveitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "142461000119104",
                "Display" => "History of vaginal intraepithelial neoplasia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "472974007",
                "Display" => "History of vasculitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1237120008",
                "Display" => "History of venous ulcer of lower leg",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1237121007",
                "Display" => "History of venous ulcer of lower limb",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473118009",
                "Display" => "History of ventricular septal defect",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "137721000119102",
                "Display" => "History of vertebral stress fracture",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429032004",
                "Display" => "History of vesicoureteric reflux",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "15647781000119101",
                "Display" => "History of villous adenoma of duodenum",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "440234007",
                "Display" => "History of violent behavior toward others",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473117004",
                "Display" => "History of viral hepatitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "59741000119106",
                "Display" => "History of visceral aneurysm",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428863007",
                "Display" => "History of vitreous floater",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16468501000119108",
                "Display" => "History of Zika virus infection",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161637005",
                "Display" => "Insurance refused - medical reasons",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1187610002",
                "Display" => "Left military service",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "445585003",
                "Display" => "Livebirth born before admission to hospital",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "442311008",
                "Display" => "Liveborn born in hospital",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "442365008",
                "Display" => "Liveborn born in hospital by cesarean section",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1187609007",
                "Display" => "Medically discharged from military service",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "394989007",
                "Display" => "Missed childhood immunizations",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "315604002",
                "Display" => "Missed contraceptive pill",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16089691000119102",
                "Display" => "Multiple liveborn in hospital by vaginal delivery",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "717807001",
                "Display" => "Multiple liveborn other than twins born in hospital",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "717808006",
                "Display" => "Multiple liveborn other than twins born outside hospital",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473386008",
                "Display" => "Never used condom",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473387004",
                "Display" => "Never used contraception",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "310596004",
                "Display" => "No H/O=>Glaucoma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "310595000",
                "Display" => "No H/O=>Iritis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "160254003",
                "Display" => "No history of cardiovascular system disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "160257005",
                "Display" => "No history of central nervous system disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "704006006",
                "Display" => "No history of cutaneous cellulitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "700143000",
                "Display" => "No history of depression",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473074004",
                "Display" => "No history of dizziness",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "438760008",
                "Display" => "No history of eclampsia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "700145007",
                "Display" => "No history of ectopic pregnancy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "160255002",
                "Display" => "No history of gastrointestinal tract disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "160256001",
                "Display" => "No history of genitourinary tract disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "473073005",
                "Display" => "No history of hearing loss",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161755009",
                "Display" => "No history of induced termination of pregnancy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "700363003",
                "Display" => "No history of malignant neoplastic disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "700146008",
                "Display" => "No history of malignant tumor of breast",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "394707001",
                "Display" => "No history of migraine",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "161745005",
                "Display" => "No history of miscarriage",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "700144006",
                "Display" => "No history of ovarian cyst",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "160259008",
                "Display" => "No history of psychiatric disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "160258000",
                "Display" => "No history of respiratory system disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "704007002",
                "Display" => "No history of sexually transmitted infectious disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "716186003",
                "Display" => "No known allergy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "716220001",
                "Display" => "No known animal allergy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "409137002",
                "Display" => "No known drug allergy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428607008",
                "Display" => "No known environmental allergy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "429625007",
                "Display" => "No known food allergy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1003774007",
                "Display" => "No known Hevea brasiliensis latex allergy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428197003",
                "Display" => "No known insect allergy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "413076004",
                "Display" => "No past history of venous thrombosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "160253009",
                "Display" => "No significant social history",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "726565008",
                "Display" => "Past history of small for gestational age baby",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "703154009",
                "Display" => "Patient reports no current disability",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "415076002",
                "Display" => "Personal history of primary malignant neoplasm of breast",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "433161004",
                "Display" => "Recent injury of posterior cruciate ligament",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "428752002",
                "Display" => "Recent myocardial infarction",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "698811001",
                "Display" => "Recent rupture of posterior cruciate ligament",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "705002000",
                "Display" => "Repeated self-induced vomiting",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1187613000",
                "Display" => "Resigned military service commission",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1187600006",
                "Display" => "Served in military service",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "1187606000",
                "Display" => "Served in military service during peacetime",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "442423001",
                "Display" => "Single liveborn born in hospital by cesarean section",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "17561000119102",
                "Display" => "Single liveborn born in hospital by vaginal delivery",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "717803002",
                "Display" => "Singleton liveborn born in hospital",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "717804008",
                "Display" => "Singleton liveborn born outside hospital",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "717805009",
                "Display" => "Singleton liveborn unspecified as to place of birth",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "16089571000119102",
                "Display" => "Triplet liveborn in hospital by cesarean section",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "442327001",
                "Display" => "Twin liveborn born in hospital",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "442342003",
                "Display" => "Twin liveborn born in hospital by cesarean section",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT "
            ],
            [
                "Code" => "717806005",
                "Display" => "Twin liveborn born outside hospital",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => "SNOMED-CT"
            ],
            [
                "Code" => "41112006",
                "Display" => "150 milligram calcium diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "7487003",
                "Display" => "200 milligram calcium diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "21941007",
                "Display" => "30 gram fat diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "62682007",
                "Display" => "50 gram fat diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "49139000",
                "Display" => "70 gram fat diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "445361000124101",
                "Display" => "Able to manage nutrition",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1149289005",
                "Display" => "Able to perform food and/or nutrition skill with difficulty",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1149197005",
                "Display" => "Above expected nutrient requirement",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "102635008",
                "Display" => "Acute deficiency state",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "30105008",
                "Display" => "Acute renal failure diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1204360006",
                "Display" => "Adequate food preparation equipment in residence",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "34170007",
                "Display" => "Adult diabetes diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226223007",
                "Display" => "Afro-Caribbean diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160580001",
                "Display" => "Alcohol consumption unknown",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "365967005",
                "Display" => "Alcohol intake - finding",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160592001",
                "Display" => "Alcohol intake above recommended sensible limits",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "429775004",
                "Display" => "Alcohol intake exceeds recommended daily limit",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "428202005",
                "Display" => "Alcohol intake within recommended daily limit",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160593006",
                "Display" => "Alcohol intake within recommended sensible limits",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226138001",
                "Display" => "Alcohol-free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "129844000",
                "Display" => "Alteration in nutrition",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "88202002",
                "Display" => "Alteration in nutrition=>less than body requirements",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "45346005",
                "Display" => "Alteration in nutrition=>more than body requirements",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "715060002",
                "Display" => "Amino acid-based infant formula",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226162006",
                "Display" => "Antioxidant mineral-rich diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226154003",
                "Display" => "Antioxidant vitamin-rich diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226224001",
                "Display" => "Asian diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226182005",
                "Display" => "Azo dye-free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226229006",
                "Display" => "Balanced diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "37824006",
                "Display" => "Basic hospital diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440291000124105",
                "Display" => "Below expected nutrient requirement",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226151006",
                "Display" => "Beta-catotene-rich diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "182925002",
                "Display" => "Biliary stone dissolving diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440401000124102",
                "Display" => "Bioactive substance intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "38226001",
                "Display" => "Bland diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "42633004",
                "Display" => "Bland diet, stage 1",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "37573006",
                "Display" => "Bland diet, stage 2",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "27938007",
                "Display" => "Bland diet, stage 3",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "30950009",
                "Display" => "Bland diet, stage 4",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "412768003",
                "Display" => "Body mass index 20-24 - normal",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162863004",
                "Display" => "Body mass index 25-29 - overweight",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162864005",
                "Display" => "Body mass index 30+ - obesity",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "408512008",
                "Display" => "Body mass index 40+ - severely obese",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "427090001",
                "Display" => "Body mass index less than 16.5",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "310252000",
                "Display" => "Body mass index less than 20",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226214009",
                "Display" => "Bowel preparation diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226202001",
                "Display" => "Brazil nut-free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "14466001",
                "Display" => "Bread exchange list",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226230001",
                "Display" => "Bristol diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "9799002",
                "Display" => "Burn patient diet, high calorie, high protein",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226185007",
                "Display" => "Butylated hydroxyanisole-free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226186008",
                "Display" => "Butylated hydroxytoluene-free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "111176008",
                "Display" => "Calcium diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "12631007",
                "Display" => "Calcium restricted diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "76426001",
                "Display" => "Calorie diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "77806000",
                "Display" => "Calorie restricted diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "278905001",
                "Display" => "CAPD diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "42239005",
                "Display" => "Carbohydrate diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "66539004",
                "Display" => "Carbohydrate restricted diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226123002",
                "Display" => "Carbohydrate-free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "63526009",
                "Display" => "Cardiac semi-soft 2 gram sodium diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "79367009",
                "Display" => "Child diabetes diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226231002",
                "Display" => "Chinese diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226191009",
                "Display" => "Chocolate-free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160672004",
                "Display" => "Cholesterol-lowering diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "102636009",
                "Display" => "Chronic deficiency state",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "15859004",
                "Display" => "Chronic hemodialysis diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "65579002",
                "Display" => "Chronic renal failure diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226220005",
                "Display" => "Clean diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "54500007",
                "Display" => "Clear fluid diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226192002",
                "Display" => "Cocoa-free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "445441000124108",
                "Display" => "Composition of enteral nutrition inappropriate",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1156885001",
                "Display" => "Composition of nutrient intake consistent with requirement",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1156254000",
                "Display" => "Composition of nutrient intake inconsistent with requirement",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1141825006",
                "Display" => "Composition of nutritional intake of amino acid inconsistent with requirement",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1156255004",
                "Display" => "Composition of nutritional intake of carbohydrate inconsistent with requirement",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1141823004",
                "Display" => "Composition of nutritional intake of fat and oil inconsistent with requirement",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1141822009",
                "Display" => "Composition of nutritional intake of protein and/or protein derivative inconsistent with requirement",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "445431000124103",
                "Display" => "Composition of parenteral nutrition inappropriate",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "31002004",
                "Display" => "Controlled potassium, controlled sodium and controlled protein diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226199006",
                "Display" => "Cow's milk protein-free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226198003",
                "Display" => "Cow's milk-free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1161000175101",
                "Display" => "Decreased alcohol consumption",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "6497000",
                "Display" => "Decreased body mass index",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "42096009",
                "Display" => "Dental liquid diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "84805004",
                "Display" => "Dental soft diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160670007",
                "Display" => "Diabetic diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "315207000",
                "Display" => "Diabetic lipid lowering diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "315208005",
                "Display" => "Diabetic weight reducing diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "310503003",
                "Display" => "Diet average",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226215005",
                "Display" => "Diet for balance study",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "73789003",
                "Display" => "Diet for special test",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "310500000",
                "Display" => "Diet good",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162522003",
                "Display" => "Diet high in insoluble fiber",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162516007",
                "Display" => "Diet high in monounsaturates",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162515006",
                "Display" => "Diet high in polyunsaturates",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162517003",
                "Display" => "Diet high in saturated fats",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162521005",
                "Display" => "Diet high in soluble fiber",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "408340004",
                "Display" => "Diet high intake - oily fish",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "413297007",
                "Display" => "Diet not appropriate for age",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "310502008",
                "Display" => "Diet poor",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "41829006",
                "Display" => "Dietary finding",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162512009",
                "Display" => "Dietary history",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "284648005",
                "Display" => "Dietary intake finding",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "366363005",
                "Display" => "Dietary potassium intake - finding",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "284655007",
                "Display" => "Dietary requirement finding",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "366361007",
                "Display" => "Dietary sodium intake - finding",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1162927005",
                "Display" => "Dietary sodium intake normal",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "788006",
                "Display" => "Disease-related diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "366357001",
                "Display" => "Drink intake - finding",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "302322006",
                "Display" => "Egg-free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226193007",
                "Display" => "Elemental diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226194001",
                "Display" => "Elimination diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "371597004",
                "Display" => "Emaciated",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "83853005",
                "Display" => "Enteral formula",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "445311000124104",
                "Display" => "Enteral nutrition administration method inappropriate",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "926364008",
                "Display" => "Enteral nutrition infusion finding",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440481000124106",
                "Display" => "Excessive beta glucan intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440421000124107",
                "Display" => "Excessive bioactive substance intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "441021000124107",
                "Display" => "Excessive boron intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440491000124109",
                "Display" => "Excessive caffeine intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1148947003",
                "Display" => "Excessive chloride salt intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "441031000124105",
                "Display" => "Excessive cobalt intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "275386008",
                "Display" => "Excessive coffee drinker",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440381000124102",
                "Display" => "Excessive enteral nutrition infusion",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "846619006",
                "Display" => "Excessive fat intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "880108004",
                "Display" => "Excessive intake of ascorbic acid",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440771000124101",
                "Display" => "Excessive intake of biotin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "890465009",
                "Display" => "Excessive intake of calcium",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "870404000",
                "Display" => "Excessive intake of carbohydrate",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "441001000124102",
                "Display" => "Excessive intake of chromium",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "441871000124101",
                "Display" => "Excessive intake of copper",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "878790004",
                "Display" => "Excessive intake of energy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440961000124106",
                "Display" => "Excessive intake of fluoride",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "792809000",
                "Display" => "Excessive intake of folate and/or folate derivative",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "789246006",
                "Display" => "Excessive intake of high intensity sweetener additive",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440971000124104",
                "Display" => "Excessive intake of iodine",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "876833001",
                "Display" => "Excessive intake of iron",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440991000124103",
                "Display" => "Excessive intake of manganese",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "441011000124104",
                "Display" => "Excessive intake of molybdenum",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "880102003",
                "Display" => "Excessive intake of niacin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440761000124108",
                "Display" => "Excessive intake of pantothenic acid",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "890473000",
                "Display" => "Excessive intake of phosphorus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "876834007",
                "Display" => "Excessive intake of plant fiber",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "890467001",
                "Display" => "Excessive intake of potassium",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "878901001",
                "Display" => "Excessive intake of protein and/or protein derivative",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "880104002",
                "Display" => "Excessive intake of riboflavin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440981000124101",
                "Display" => "Excessive intake of selenium",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "880106000",
                "Display" => "Excessive intake of thiamine",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "870465001",
                "Display" => "Excessive intake of vitamin A and/or vitamin A derivative",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1144995004",
                "Display" => "Excessive intake of vitamin B12 and/or vitamin B12 derivative",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1144813009",
                "Display" => "Excessive intake of vitamin B6 and/or vitamin B6 derivative",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "870471007",
                "Display" => "Excessive intake of vitamin D and/or vitamin D derivative",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "870473005",
                "Display" => "Excessive intake of vitamin E and/or vitamin E derivative",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "870475003",
                "Display" => "Excessive intake of vitamin K and/or vitamin K derivative",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "890471003",
                "Display" => "Excessive intake of zinc",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440941000124107",
                "Display" => "Excessive magnesium intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "441931000124109",
                "Display" => "Excessive mineral intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440501000124101",
                "Display" => "Excessive non-nutritive food additive intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440351000124105",
                "Display" => "Excessive oral intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440391000124104",
                "Display" => "Excessive parenteral nutrition infusion",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440511000124103",
                "Display" => "Excessive plant stanol ester intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440521000124106",
                "Display" => "Excessive plant sterol ester intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440531000124109",
                "Display" => "Excessive psyllium intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440921000124100",
                "Display" => "Excessive sodium intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440541000124104",
                "Display" => "Excessive soy protein intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1148989006",
                "Display" => "Excessive sulfate salt intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "441911000124103",
                "Display" => "Excessive vitamin intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "39980005",
                "Display" => "Fat controlled diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "71809002",
                "Display" => "Fat diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "14895001",
                "Display" => "Fat exchange list",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226149007",
                "Display" => "Fat soluble vitamin-rich diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "301331008",
                "Display" => "Finding of body mass index",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "366364004",
                "Display" => "Finding of nutritional status",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226208002",
                "Display" => "Fluid restricted diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226148004",
                "Display" => "Folic acid-rich diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226179000",
                "Display" => "Food additive modified diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226180002",
                "Display" => "Food additive-free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "409002",
                "Display" => "Food allergy diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "366356005",
                "Display" => "Food and drink intake - finding",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226181003",
                "Display" => "Food coloring-free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226232009",
                "Display" => "Food combining diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "39908000",
                "Display" => "Food exchange list",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "733423003",
                "Display" => "Food insecurity",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1078229009",
                "Display" => "Food security",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "46522005",
                "Display" => "Fruit exchange list",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "41449007",
                "Display" => "General diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "77318000",
                "Display" => "General diet for adult",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "30852000",
                "Display" => "General diet for child",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "44963006",
                "Display" => "General diet for pregnancy and lactation",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "88847008",
                "Display" => "General liquid diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160671006",
                "Display" => "Gluten free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226233004",
                "Display" => "Halal meat diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "89211009",
                "Display" => "Hard diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226234005",
                "Display" => "Healthy diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "278904002",
                "Display" => "Hemodialysis diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226104009",
                "Display" => "High alpha-linolenic acid diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226081000",
                "Display" => "High biological value protein diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226120004",
                "Display" => "High carbohydrate diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226172009",
                "Display" => "High chromium diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226121000",
                "Display" => "High complex carbohydrate diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226097005",
                "Display" => "High fat diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "90006008",
                "Display" => "High fat meat exchange list",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226107002",
                "Display" => "High fish oil diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226209005",
                "Display" => "High fluid diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226161004",
                "Display" => "High iron diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226106006",
                "Display" => "High linoleic acid diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226160003",
                "Display" => "High magnesium diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226156001",
                "Display" => "High mineral diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226099008",
                "Display" => "High monounsaturated fat diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226100000",
                "Display" => "High monounsaturated fatty acid diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226103003",
                "Display" => "High n-3 polyunsaturated fatty acid diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226105005",
                "Display" => "High n-6 polyunsaturated fatty acid diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226159008",
                "Display" => "High phosphate diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226101001",
                "Display" => "High polyunsaturated fat diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226102008",
                "Display" => "High polyunsaturated fatty acid diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "61745006",
                "Display" => "High protein, high fat, low carbohydrate diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "11739001",
                "Display" => "High residue diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226173004",
                "Display" => "High selenium diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226122007",
                "Display" => "High simple carbohydrate diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "412744006",
                "Display" => "High sugar diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "27029007",
                "Display" => "Hyperalimentation formula",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "34394003",
                "Display" => "Hyperalimentation formula for burn hypermetabolism",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "85544008",
                "Display" => "Hyperalimentation formula for digestive tract maldevelopment",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "865004",
                "Display" => "Hyperalimentation formula for ileus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "38258006",
                "Display" => "Hyperalimentation formula for inflammatory bowel disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "64460009",
                "Display" => "Hyperalimentation formula for intestinal fistula",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "47016003",
                "Display" => "Hyperalimentation formula for pancreatitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "48325002",
                "Display" => "Hyperalimentation formula for peritonitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "74930008",
                "Display" => "Hyperalimentation formula for renal failure",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "15362005",
                "Display" => "Hyperalimentation formula for severe diarrhea",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "16013009",
                "Display" => "Hyperalimentation formula for short bowel syndrome",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "56718006",
                "Display" => "Hyperlipoproteinemia diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "9617008",
                "Display" => "Hyperlipoproteinemia diet, type I",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "32671009",
                "Display" => "Hyperlipoproteinemia diet, type IIa",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "17902004",
                "Display" => "Hyperlipoproteinemia diet, type IIb and type III",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "77063006",
                "Display" => "Hyperlipoproteinemia diet, type IV",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "55765009",
                "Display" => "Hyperlipoproteinemia diet, type V",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "25875002",
                "Display" => "Hypoallergenic infant formula",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "12905008",
                "Display" => "Hypoglycemia diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "190671002",
                "Display" => "Imbalance of constituents of food intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "707847004",
                "Display" => "Imbalance of nutrient intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "310264008",
                "Display" => "Immunocompromised diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "698859001",
                "Display" => "Impaired nutrient utilization",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1145522009",
                "Display" => "Improvement in nutritional status",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440431000124105",
                "Display" => "Inadequate beta glucan intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440411000124104",
                "Display" => "Inadequate bioactive substance intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440901000124105",
                "Display" => "Inadequate boron intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1148948008",
                "Display" => "Inadequate chloride salt intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440911000124108",
                "Display" => "Inadequate cobalt intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440361000124107",
                "Display" => "Inadequate enteral nutrition infusion",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "102610002",
                "Display" => "Inadequate food diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1197634009",
                "Display" => "Inadequate food preparation equipment in residence",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "880109007",
                "Display" => "Inadequate intake of ascorbic acid",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440731000124104",
                "Display" => "Inadequate intake of biotin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "890466005",
                "Display" => "Inadequate intake of calcium",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "870405004",
                "Display" => "Inadequate intake of carbohydrate",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440881000124108",
                "Display" => "Inadequate intake of chromium",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440841000124102",
                "Display" => "Inadequate intake of copper",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "878789008",
                "Display" => "Inadequate intake of energy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "880110002",
                "Display" => "Inadequate intake of fat and oil",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440831000124107",
                "Display" => "Inadequate intake of fluoride",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "792808008",
                "Display" => "Inadequate intake of folate and/or folate derivative",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440851000124100",
                "Display" => "Inadequate intake of iodine",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "895530008",
                "Display" => "Inadequate intake of iron",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440871000124105",
                "Display" => "Inadequate intake of manganese",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440891000124106",
                "Display" => "Inadequate intake of molybdenum",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "880103008",
                "Display" => "Inadequate intake of niacin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440721000124102",
                "Display" => "Inadequate intake of pantothenic acid",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "878899005",
                "Display" => "Inadequate intake of plant fiber",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "890468006",
                "Display" => "Inadequate intake of potassium",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "897491008",
                "Display" => "Inadequate intake of protein and/or protein derivative",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "880105001",
                "Display" => "Inadequate intake of riboflavin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440861000124103",
                "Display" => "Inadequate intake of selenium",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "880107009",
                "Display" => "Inadequate intake of thiamine",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "870466000",
                "Display" => "Inadequate intake of vitamin A and/or vitamin A derivative",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1144935002",
                "Display" => "Inadequate intake of vitamin B12 and/or vitamin B12 derivative",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1144812004",
                "Display" => "Inadequate intake of vitamin B6 and/or vitamin B6 derivative",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "870472000",
                "Display" => "Inadequate intake of vitamin D and/or vitamin D derivative",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "870474004",
                "Display" => "Inadequate intake of vitamin E and/or vitamin E derivative",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "870476002",
                "Display" => "Inadequate intake of vitamin K and/or vitamin K derivative",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "890472005",
                "Display" => "Inadequate intake of zinc",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440791000124100",
                "Display" => "Inadequate magnesium intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "441921000124106",
                "Display" => "Inadequate mineral intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "699653008",
                "Display" => "Inadequate oral food intake for physiological needs",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440321000124101",
                "Display" => "Inadequate oral intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440371000124100",
                "Display" => "Inadequate parenteral nutrition infusion",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440801000124104",
                "Display" => "Inadequate phosphorus intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440441000124100",
                "Display" => "Inadequate plant stanol ester intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440451000124103",
                "Display" => "Inadequate plant sterol ester intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440461000124101",
                "Display" => "Inadequate psyllium intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440811000124101",
                "Display" => "Inadequate sodium intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440471000124108",
                "Display" => "Inadequate soy protein intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1148988003",
                "Display" => "Inadequate sulfate salt intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "441901000124101",
                "Display" => "Inadequate vitamin intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1181000119106",
                "Display" => "Inappropriate diet and eating habits",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "699523006",
                "Display" => "Inappropriate infusion of enteral nutrition",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "699524000",
                "Display" => "Inappropriate infusion of parenteral nutrition",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "707846008",
                "Display" => "Inappropriate intake of amino acid",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "707844006",
                "Display" => "Inconsistent carbohydrate intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "48499001",
                "Display" => "Increased body mass index",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "68097001",
                "Display" => "Increased calorie diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "14627000",
                "Display" => "Increased protein diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "55923008",
                "Display" => "Infant diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "86433007",
                "Display" => "Infant diet 0-12 months=>human milk, vitamin D and C, fluoride and iron",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "83346009",
                "Display" => "Infant diet 5-7 months=>cereal",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "74424000",
                "Display" => "Infant diet 6 months=>rice, barley, iron, no honey",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "111177004",
                "Display" => "Infant diet 6-8 months=>vegetables, fruits and fruit juice",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "80359000",
                "Display" => "Infant diet 7-9 months=>meat and egg",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "105956001",
                "Display" => "Infant diet AND/OR formula",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "91555003",
                "Display" => "Infant formula",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "31609009",
                "Display" => "Infant formula for metabolic dysfunction",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "7631003",
                "Display" => "Infant formula with medium chain triglycerides",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "735939003",
                "Display" => "Insufficient intake of food and water with self neglect",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "91633000",
                "Display" => "Iron free infant formula",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "13964001",
                "Display" => "Iron supplement infant formula",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "926305006",
                "Display" => "Jain diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "91584007",
                "Display" => "Lactose controlled diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "78502005",
                "Display" => "Lactose free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "6552007",
                "Display" => "Lactose free infant formula",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "6329009",
                "Display" => "Lean meat exchange list",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "182924003",
                "Display" => "Light diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1155680000",
                "Display" => "Limited access to nutrition supplies",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226115004",
                "Display" => "Lipid-lowering diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "105957005",
                "Display" => "Liquid AND/OR soft diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "7564008",
                "Display" => "Liquid cardiac diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "10888001",
                "Display" => "Liquid diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226210000",
                "Display" => "Liquidized diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226195000",
                "Display" => "Low allergen diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226086005",
                "Display" => "Low biological value protein diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "39545002",
                "Display" => "Low cholesterol-low saturated fat diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226125009",
                "Display" => "Low complex carbohydrate diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226175006",
                "Display" => "Low copper diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226095002",
                "Display" => "Low cysteine diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226117007",
                "Display" => "Low density lipoprotein-lowering diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "16208003",
                "Display" => "Low fat diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "82285009",
                "Display" => "Low fat wired jaw diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226184006",
                "Display" => "Low food antioxidant diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226187004",
                "Display" => "Low food preservative diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226128006",
                "Display" => "Low fructose diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226126005",
                "Display" => "Low galactose diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226127001",
                "Display" => "Low glucose diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226167000",
                "Display" => "Low iron diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226090007",
                "Display" => "Low leucine diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226092004",
                "Display" => "Low lysine diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226166009",
                "Display" => "Low magnesium diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226177003",
                "Display" => "Low manganese diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226089003",
                "Display" => "Low methionine diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226163001",
                "Display" => "Low mineral diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226189001",
                "Display" => "Low monosodium glutamate diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226112001",
                "Display" => "Low monounsaturated fat diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226178008",
                "Display" => "Low nickel diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226135003",
                "Display" => "Low non-starch polysaccharide diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226165008",
                "Display" => "Low phosphate diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226113006",
                "Display" => "Low polyunsaturated fat diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160673009",
                "Display" => "Low protein diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160675002",
                "Display" => "Low residue diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226197008",
                "Display" => "Low salicylate diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226111008",
                "Display" => "Low saturated fat diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226124008",
                "Display" => "Low simple carbohydrate diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "386619000",
                "Display" => "Low sodium diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226129003",
                "Display" => "Low sucrose diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "386615006",
                "Display" => "Low sugar diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226190005",
                "Display" => "Low sulfur dioxide diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226196004",
                "Display" => "Low tyramine diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226094003",
                "Display" => "Low tyrosine diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226091006",
                "Display" => "Low valine diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226216006",
                "Display" => "Low vanillyl mandelic acid diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "102268008",
                "Display" => "Macrobiotic diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "408511001",
                "Display" => "Meal substitute used",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "63740007",
                "Display" => "Mechanical regular diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "31150002",
                "Display" => "Medium fat meat exchange list",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226217002",
                "Display" => "Metabolic diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "85778000",
                "Display" => "Milk exchange list",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "7285009",
                "Display" => "Milk free infant formula",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "302320003",
                "Display" => "Milk-free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226188009",
                "Display" => "Minimal benzoate diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226110009",
                "Display" => "Minimal fat diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226114000",
                "Display" => "Minimal long chain triglyceride diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "60929008",
                "Display" => "Miscellaneous diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226136002",
                "Display" => "Modified alcohol diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226087001",
                "Display" => "Modified amino acid diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "91209001",
                "Display" => "Modified basic hospital diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226096001",
                "Display" => "Modified branched chain amino acid diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226118002",
                "Display" => "Modified carbohydrate diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "310265009",
                "Display" => "Modified electrolyte diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226078005",
                "Display" => "Modified energy diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226088006",
                "Display" => "Modified essential amino acid diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226132000",
                "Display" => "Modified fiber diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226155002",
                "Display" => "Modified mineral diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226093009",
                "Display" => "Modified non-essential amino acid diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226207007",
                "Display" => "Modified texture diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226139009",
                "Display" => "Modified vitamin diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "54970002",
                "Display" => "Monoamine restricted diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226235006",
                "Display" => "Muesli belt diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226225000",
                "Display" => "Muslim diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226144002",
                "Display" => "Niacin-rich diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "386620006",
                "Display" => "No added salt diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "386636008",
                "Display" => "No added sugar diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226238008",
                "Display" => "No beef diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226237003",
                "Display" => "No pork diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226236007",
                "Display" => "No red meat diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226222002",
                "Display" => "Non-therapeutic diets",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "35425004",
                "Display" => "Normal body mass index",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "36823005",
                "Display" => "Normal diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226200009",
                "Display" => "Nut-free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "366358006",
                "Display" => "Nutrient intake - finding",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "445261000124106",
                "Display" => "Nutrition impaired",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "445381000124106",
                "Display" => "Nutrition impaired due to imbalance of nutrients",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "445281000124101",
                "Display" => "Nutrition impaired due to limited access to healthful foods",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "47563007",
                "Display" => "Nutritional deficiency state",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "284670008",
                "Display" => "Nutritionally compromised",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "112281000119102",
                "Display" => "Overconsumption of milk in childhood",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162538009",
                "Display" => "Ovo-lacto-vegetarian",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "64300006",
                "Display" => "Oxalate restricted diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "11674008",
                "Display" => "Parenteral nutrient",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "445321000124107",
                "Display" => "Parenteral nutrition administration method inappropriate",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "926365009",
                "Display" => "Parenteral nutrition infusion finding",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "447951000124108",
                "Display" => "Patient dissatisfied with nutrition regime",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160660005",
                "Display" => "Patient-initiated diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226201008",
                "Display" => "Peanut-free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226082007",
                "Display" => "Peptide modified diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226084008",
                "Display" => "Peptide-based diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "810591000000100",
                "Display" => "Pescetarian",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "83573009",
                "Display" => "Phenylalanine restricted diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "182927005",
                "Display" => "Phenylalanine-free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "111174006",
                "Display" => "Post-laryngectomy diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "415150004",
                "Display" => "Postoperative diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "55180007",
                "Display" => "Potassium diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "26041009",
                "Display" => "Potassium restricted diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440341000124108",
                "Display" => "Predicted excessive energy intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "700360000",
                "Display" => "Predicted excessive nutrient intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440331000124103",
                "Display" => "Predicted inadequate energy intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "700361001",
                "Display" => "Predicted inadequate nutrient intake",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "89571002",
                "Display" => "Premature infant diet=>vitamin E at 10 days and iron at 3 weeks",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "76713001",
                "Display" => "Protein diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "77698005",
                "Display" => "Protein exchange list",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "29958000",
                "Display" => "Protein hydrolysate",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "15721002",
                "Display" => "Protein supplementary feedings diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "260226009",
                "Display" => "Protein-rich meal",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226211001",
                "Display" => "Pureed diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "87613006",
                "Display" => "Purine diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "22745007",
                "Display" => "Purine restricted diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "10396001",
                "Display" => "Radiation diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226239000",
                "Display" => "Rastafarian diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "426116001",
                "Display" => "Ready for enhanced nutrition",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "22073001",
                "Display" => "Regular wired jaw diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "33489005",
                "Display" => "Renal disease diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "57883007",
                "Display" => "Renin test diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226218007",
                "Display" => "Research diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226137006",
                "Display" => "Restricted alcohol diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "3528008",
                "Display" => "Restricted carbohydrate fat controlled diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162536008",
                "Display" => "Restricted diet pattern",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "15108003",
                "Display" => "Restricted fiber diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "77943002",
                "Display" => "Selected 20 gram protein diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226240003",
                "Display" => "Seventh Day Adventist diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226085009",
                "Display" => "Short-chain peptide-based diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226228003",
                "Display" => "Sikh diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226212008",
                "Display" => "Single texture diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "20676001",
                "Display" => "Sodium diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "111175007",
                "Display" => "Sodium restricted diet for use during pregnancy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "14044002",
                "Display" => "Sodium restricted diet, 20 milliequivalents",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "54123004",
                "Display" => "Sodium restricted diet, 40 milliequivalents",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "40546006",
                "Display" => "Sodium restricted diet, 90 milliequivalents",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "105955002",
                "Display" => "Sodium, potassium AND/OR calcium diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "78150000",
                "Display" => "Soft diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "714033002",
                "Display" => "Soy-based infant formula",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226204000",
                "Display" => "Soy-free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "4550001",
                "Display" => "Special infant formula",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "260229002",
                "Display" => "Standard meal",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226221009",
                "Display" => "Sterile diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226241004",
                "Display" => "Stone age diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "281014009",
                "Display" => "Strict vegetarian",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226183000",
                "Display" => "Tartrazine-free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "105958000",
                "Display" => "Test AND/OR disease related diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226219004",
                "Display" => "Test diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226077000",
                "Display" => "Therapeutic diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226213003",
                "Display" => "Thickened fluids diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226116003",
                "Display" => "Triglyceride-lowering diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "83813007",
                "Display" => "Tube feeding diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "424890008",
                "Display" => "Unbalanced diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "248325000",
                "Display" => "Undernourished",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "138045004",
                "Display" => "Vegan diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "267111003",
                "Display" => "Vegan or strict vegetarian",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "43577009",
                "Display" => "Vegetable exchange list",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "300928006",
                "Display" => "Vegetarian",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226079002",
                "Display" => "Very low energy diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226109004",
                "Display" => "Very low fat diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226164007",
                "Display" => "Very low sodium diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226242006",
                "Display" => "Vietnamese diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226150007",
                "Display" => "Vitamin A-rich diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226142003",
                "Display" => "Vitamin B1-rich diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226147009",
                "Display" => "Vitamin B12-rich diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226143008",
                "Display" => "Vitamin B2-rich diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226146000",
                "Display" => "Vitamin B6-rich diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226145001",
                "Display" => "Vitamin C-rich diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226152004",
                "Display" => "Vitamin D-rich diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226153009",
                "Display" => "Vitamin E-rich diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "52659007",
                "Display" => "Vitamin K restricted diet during anticoagulation therapy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226140006",
                "Display" => "Vitamin-rich diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226141005",
                "Display" => "Water soluble vitamin-rich diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "310245002",
                "Display" => "Weaning diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "703977005",
                "Display" => "Weight gain diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "33861001",
                "Display" => "Weight maintenance regimen",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "359649009",
                "Display" => "Weight reduction diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "248324001",
                "Display" => "Well nourished",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226243001",
                "Display" => "West African diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226205004",
                "Display" => "Wheat-free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "42289002",
                "Display" => "Wired jaw diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "226206003",
                "Display" => "Yeast-free diet",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "721295000",
                "Display" => "Acquired thiamine deficiency anemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "762498002",
                "Display" => "Acute malnutrition in adolescence",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "762497007",
                "Display" => "Acute malnutrition in childhood",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "762496003",
                "Display" => "Acute malnutrition in infancy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "16917007",
                "Display" => "Acute zinc deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "129588001",
                "Display" => "Adult failure to thrive syndrome",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "66576001",
                "Display" => "African nutritional hemochromatosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "29756008",
                "Display" => "Alcoholic pellagra",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "360554000",
                "Display" => "Alimentary edema",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "82994006",
                "Display" => "Amino acid deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "20307000",
                "Display" => "Ariboflavinosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "74257000",
                "Display" => "Arrested development following protein-calorie malnutrition",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "76169001",
                "Display" => "Ascorbic acid deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "109859000",
                "Display" => "Ascorbic acid deficiency with hemorrhage",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "36656008",
                "Display" => "Beriberi",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "732959007",
                "Display" => "Beta-propeller protein-associated neurodegeneration",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "413652008",
                "Display" => "Biotin deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "49607006",
                "Display" => "Biotin deficiency disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "399144008",
                "Display" => "Bronze diabetes",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238117007",
                "Display" => "Calcium deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "222376002",
                "Display" => "Calorie overload",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "61179004",
                "Display" => "Cardiac beriberi",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "421784001",
                "Display" => "Carnitine deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "55341000119107",
                "Display" => "Carnitine deficiency due to inborn error of metabolism",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238112001",
                "Display" => "Carnitine nutritional deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "711403001",
                "Display" => "Cerebral folate transport deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238116003",
                "Display" => "Chloride deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238113006",
                "Display" => "Choline deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "43595007",
                "Display" => "Chromium deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "441971000124107",
                "Display" => "Chronic disease-related malnutrition",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "73281004",
                "Display" => "Chronic zinc deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "190634004",
                "Display" => "Cobalamin deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "732264002",
                "Display" => "Coenzyme A synthase protein associated neurodegeneration",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "278503003",
                "Display" => "Congenital hypothyroidism with diffuse goiter",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "237515009",
                "Display" => "Congenital hypothyroidism without goiter",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "217710005",
                "Display" => "Congenital iodine deficiency syndrome",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "237565000",
                "Display" => "Congenital iodine deficiency syndrome of mixed type",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "237566004",
                "Display" => "Congenital iodine deficiency syndrome of neurological type",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "93359004",
                "Display" => "Congenital malposition of the thyroid gland",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238107002",
                "Display" => "Deficiency of macronutrients",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238111008",
                "Display" => "Deficiency of micronutrients",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "190669002",
                "Display" => "Deficiency of multiple nutrient elements",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "371437003",
                "Display" => "Deficiency of selenium AND/OR vitamin E",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1149073003",
                "Display" => "Deficiency of taurine",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "386070008",
                "Display" => "Deficiency of vitamin D2",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "386072000",
                "Display" => "Deficiency of vitamin D3",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "386073005",
                "Display" => "Deficiency of vitamin K1",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "386077006",
                "Display" => "Deficiency of vitamin K2",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "287519002",
                "Display" => "Deprivation of food",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "190656001",
                "Display" => "Dietary calcium deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "21535005",
                "Display" => "Dietary deficiency of selenium AND vitamin E",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "190657005",
                "Display" => "Dietary iodine deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "190660003",
                "Display" => "Dietary selenium deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "190661004",
                "Display" => "Dietary zinc deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1163019009",
                "Display" => "Diffuse endemic goiter",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "124910006",
                "Display" => "Disorder of biotin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "124883001",
                "Display" => "Disorder of carotene",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "363089008",
                "Display" => "Disorder of fetal nutrition",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "302872003",
                "Display" => "Disorder of hyperalimentation",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "131120009",
                "Display" => "Disorder of vitamin A",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "386066000",
                "Display" => "Disorder of vitamin B",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "386067009",
                "Display" => "Disorder of vitamin B12",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "386065001",
                "Display" => "Disorder of vitamin C",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "386068004",
                "Display" => "Disorder of vitamin D",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "386069007",
                "Display" => "Disorder of vitamin D2",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "386071007",
                "Display" => "Disorder of vitamin D3",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "363092007",
                "Display" => "Disorder of vitamin E",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "386074004",
                "Display" => "Disorder of vitamin K",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "386075003",
                "Display" => "Disorder of vitamin K1",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "386076002",
                "Display" => "Disorder of vitamin K2",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "403626007",
                "Display" => "Drug-induced pellagra",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "71021002",
                "Display" => "Dry beriberi",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "19901000119103",
                "Display" => "Edema co-occurrent and due to nutritional deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "212966005",
                "Display" => "Effects of hunger",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "440092001",
                "Display" => "Endemic congenital iodine deficiency syndrome of myxedematous type",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "75065003",
                "Display" => "Endemic cretinism",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "56805008",
                "Display" => "Endemic goiter",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "402484008",
                "Display" => "Endemic nutritional zinc deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "7772007",
                "Display" => "Erythropoietic hemochromatosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238114000",
                "Display" => "Essential fatty acid deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238130008",
                "Display" => "Excess intake of macronutrients",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238138001",
                "Display" => "Excess intake of micronutrients",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "54840006",
                "Display" => "Failure to thrive",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "433476000",
                "Display" => "Failure to thrive in infant",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "421660003",
                "Display" => "Failure to thrive in infant with AIDS (acquired immunodeficiency syndrome)",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "134251000119105",
                "Display" => "Failure to thrive in neonate",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "763531001",
                "Display" => "Familial benign copper deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "774151000",
                "Display" => "Ferro-cerebro-cutaneous syndrome",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "206164002",
                "Display" => "Fetus small-for-dates with signs of malnutrition",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "721164002",
                "Display" => "Fluorine deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "10180006",
                "Display" => "Focal hemosiderosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "190633005",
                "Display" => "Folic acid deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "75975003",
                "Display" => "Folic acid deficiency (non anemic)",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1230310007",
                "Display" => "FTH1-related iron overload",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "45085008",
                "Display" => "Gopalan's syndrome",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "399187006",
                "Display" => "Hemochromatosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "143101000119101",
                "Display" => "Hemochromatosis following repeated red blood cell transfusion",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1186847009",
                "Display" => "Hemochromatosis type 1",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "719974003",
                "Display" => "Hemochromatosis type 3",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "719975002",
                "Display" => "Hemochromatosis type 4",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "39011001",
                "Display" => "Hemosiderosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "190847006",
                "Display" => "Hemosiderosis, acquired",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "83761007",
                "Display" => "Hepatic hemosiderosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "35400008",
                "Display" => "Hereditary hemochromatosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "35487009",
                "Display" => "Hypercarotinemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "53798001",
                "Display" => "Hypervitaminosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "64559002",
                "Display" => "Hypervitaminosis A",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238146000",
                "Display" => "Hypervitaminosis B6",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "27712000",
                "Display" => "Hypervitaminosis D",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "90512009",
                "Display" => "Hypervitaminosis E",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "29405003",
                "Display" => "Hypervitaminosis, B complex",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "19577007",
                "Display" => "Hypocupremia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "408670001",
                "Display" => "Iatrogenic carnitine deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "399053004",
                "Display" => "Idiopathic hemochromatosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "40527005",
                "Display" => "Idiopathic pulmonary hemosiderosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "48026007",
                "Display" => "Inanition",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "286542000",
                "Display" => "Inanition due to lack of food",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238126005",
                "Display" => "Infantile beriberi",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "88153005",
                "Display" => "Infantile scurvy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238121000",
                "Display" => "Iodine deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "45476004",
                "Display" => "Iodine deficiency disease, non goiter",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "237562002",
                "Display" => "Iodine deficiency syndrome",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "190279008",
                "Display" => "Iodine hypothyroidism",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "237571006",
                "Display" => "Iodine-deficiency-related multinodular endemic goiter",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "35240004",
                "Display" => "Iron deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "60737008",
                "Display" => "Iron overload",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "50855007",
                "Display" => "Juvenile hemochromatosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "69482004",
                "Display" => "Korsakoff's psychosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "191471000",
                "Display" => "Korsakov's alcoholic psychosis with peripheral neuritis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "58262005",
                "Display" => "Kwashiorkor",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "64177003",
                "Display" => "Light-for-dates with signs of fetal malnutrition",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "123968003",
                "Display" => "Lycopenemia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238118002",
                "Display" => "Magnesium deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238143008",
                "Display" => "Magnesium overload",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "272588001",
                "Display" => "Malnutrition (calorie)",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "419261006",
                "Display" => "Malnutrition due to child maltreatment",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "13365009",
                "Display" => "Malnutrition following gastrointestinal surgery",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "10812131000119108",
                "Display" => "Malnutrition in mother complicating childbirth",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "199741009",
                "Display" => "Malnutrition in pregnancy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "77702009",
                "Display" => "Malnutrition of mild degree (Gomez=>75 percent to less than 90 percent of standard weight)",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "77091003",
                "Display" => "Malnutrition of moderate degree (Gomez=>60 percent to less than 75 percent of standard weight)",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "47421005",
                "Display" => "Manganese deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238109004",
                "Display" => "Marasmic kwashiorkor",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "773549000",
                "Display" => "Maternal riboflavin deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "190603003",
                "Display" => "Mild protein-calorie malnutrition (weight for age 75-89 percent of standard)",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "707441009",
                "Display" => "Milk-induced pulmonary disease in infant",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "111379007",
                "Display" => "Mineral deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238139009",
                "Display" => "Mineral excess",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "190606006",
                "Display" => "Moderate protein energy malnutrition",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "190602008",
                "Display" => "Moderate protein-calorie malnutrition (weight for age 60-74 percent of standard)",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238122007",
                "Display" => "Molybdenum deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "4039009",
                "Display" => "Multiple vitamin deficiency disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "17091000",
                "Display" => "Multiple vitamin excess disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "84264005",
                "Display" => "Muscle carnitine deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "64491003",
                "Display" => "Myxedematous form of cretinism",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "6160004",
                "Display" => "Neonatal hemochromatosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1142071000",
                "Display" => "Neonatal iron overload",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "870357003",
                "Display" => "Neonatal nutritional zinc deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1010297003",
                "Display" => "Neonatal vitamin B12 deficiency due to maternal vitamin B12 deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "699299001",
                "Display" => "Neuroferritinopathy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "418279001",
                "Display" => "Niacin deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "17262008",
                "Display" => "Non-alcoholic Korsakoff's psychosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "10614007",
                "Display" => "Nutrition deficiency due to a particular kind of food",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "285588004",
                "Display" => "Nutrition deficiency due to insufficient food",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "70241007",
                "Display" => "Nutritional deficiency disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "10751471000119101",
                "Display" => "Nutritional deficiency in mother complicating childbirth",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "428707000",
                "Display" => "Nutritional deficiency in pregnancy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "420691000",
                "Display" => "Nutritional deficiency with AIDS (acquired immunodeficiency syndrome)",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "61639009",
                "Display" => "Nutritional desexing syndrome",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "58136006",
                "Display" => "Nutritional disorder due to calcium-phosphorus imbalance",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "360562008",
                "Display" => "Nutritional edema without dyspigmentation of skin AND/OR hair",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "29740003",
                "Display" => "Nutritional marasmus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "33882007",
                "Display" => "Nutritional steatitis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "302869005",
                "Display" => "Nutritional stunting",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "762501002",
                "Display" => "Nutritional stunting in adolescence",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "762500001",
                "Display" => "Nutritional stunting in childhood",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "762499005",
                "Display" => "Nutritional stunting in infancy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "281583001",
                "Display" => "Nutritional wasting",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "762495004",
                "Display" => "Nutritional wasting in adolescence",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "762494000",
                "Display" => "Nutritional wasting in childhood",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "762493006",
                "Display" => "Nutritional wasting in infancy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "428484005",
                "Display" => "Organic failure to thrive",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238128006",
                "Display" => "Pantothenic acid deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "432788009",
                "Display" => "Pediatric failure to thrive",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "418186002",
                "Display" => "Pellagra",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "29834003",
                "Display" => "Pellagra neuropathy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238119005",
                "Display" => "Phosphate deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238144002",
                "Display" => "Phosphate overload",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "267410008",
                "Display" => "Physical retardation due to protein-calorie malnutrition",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "193193007",
                "Display" => "Polyneuropathy in pellagra",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "276608005",
                "Display" => "Poor fetal nutrition",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "197484002",
                "Display" => "Post-gastrointestinal tract surgery malnutrition",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238142003",
                "Display" => "Potassium overload",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "399170009",
                "Display" => "Primary hemochromatosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "273491005",
                "Display" => "Protein deficiency disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238137006",
                "Display" => "Protein overload",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "427698009",
                "Display" => "Refeeding syndrome",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "83563007",
                "Display" => "Renal hemosiderosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238141005",
                "Display" => "Salt overload",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "402485009",
                "Display" => "Secondary acquired zinc deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "83201000119108",
                "Display" => "Secondary carnitine deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "53836006",
                "Display" => "Secondary hemochromatosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "39784009",
                "Display" => "Secondary hemosiderosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "716712004",
                "Display" => "Secondary pulmonary hemosiderosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "234363001",
                "Display" => "Selective malabsorption of cyanocobalamin",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "83920001",
                "Display" => "Selenium deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "87091005",
                "Display" => "Semi-starvation",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "72031000119107",
                "Display" => "Severe malnutrition due to type 1 diabetes mellitus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "72051000119101",
                "Display" => "Severe malnutrition due to type 2 diabetes mellitus",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "360549009",
                "Display" => "Severe protein-calorie malnutrition (Gomez=>less than 60 percent of standard weight)",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "14260009",
                "Display" => "Shoshin beriberi",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "72825009",
                "Display" => "Shunt hemosiderosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "415530009",
                "Display" => "Simple obesity",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238115004",
                "Display" => "Sodium deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "84781002",
                "Display" => "Sporadic cretinism",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "212968006",
                "Display" => "Starvation",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "55178001",
                "Display" => "Starvation ketoacidosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "441951000124102",
                "Display" => "Starvation-related malnutrition",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "237567008",
                "Display" => "Subclinical iodine deficiency hypothyroidism",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1237181009",
                "Display" => "Symptomatic form of hemochromatosis type 1",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "267412000",
                "Display" => "Thiamine and niacin deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "399357009",
                "Display" => "Thiamine deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "237933007",
                "Display" => "Transcobalamin I deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "237934001",
                "Display" => "Transcobalamin II deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "69281008",
                "Display" => "Transfusion hemosiderosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1186849007",
                "Display" => "Type 2A juvenile hereditary hemochromatosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1186844002",
                "Display" => "Type 2B juvenile hereditary hemochromatosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "65404009",
                "Display" => "Undernutrition",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238123002",
                "Display" => "Vanadium deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "72000004",
                "Display" => "Vitamin A deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "49340009",
                "Display" => "Vitamin A deficiency with Bitot's spot AND conjunctival xerosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "27796003",
                "Display" => "Vitamin A deficiency with conjunctival xerosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "90653005",
                "Display" => "Vitamin A deficiency with corneal ulceration AND xerosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "35516008",
                "Display" => "Vitamin A deficiency with corneal xerosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "190612001",
                "Display" => "Vitamin A deficiency with corneal xerosis and ulcer",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "22686009",
                "Display" => "Vitamin A deficiency with follicular keratosis",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "42639000",
                "Display" => "Vitamin A deficiency with keratomalacia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "15509004",
                "Display" => "Vitamin A deficiency with night blindness",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "111400008",
                "Display" => "Vitamin A deficiency with ocular manifestation",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "28414003",
                "Display" => "Vitamin A deficiency with xeroderma",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "69316005",
                "Display" => "Vitamin A deficiency with xerophthalmia",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "190615004",
                "Display" => "Vitamin A deficiency with xerophthalmic corneal scars",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "47903000",
                "Display" => "Vitamin B deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "190631007",
                "Display" => "Vitamin B-complex deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "64117007",
                "Display" => "Vitamin B12 deficiency (non anemic)",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "386080007",
                "Display" => "Vitamin B6 deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "386081006",
                "Display" => "Vitamin B6 deficiency (non anemic)",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "34713006",
                "Display" => "Vitamin D deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1148896009",
                "Display" => "Vitamin D deficiency due to chronic kidney disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "85670002",
                "Display" => "Vitamin deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "7521001",
                "Display" => "Vitamin disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "54137008",
                "Display" => "Vitamin E deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "52675005",
                "Display" => "Vitamin K deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1286003",
                "Display" => "Vitamin K deficiency coagulation disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "9210000",
                "Display" => "Vitamin P deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288517002",
                "Display" => "Wasting disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "21007002",
                "Display" => "Wernicke's disease",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "67360000",
                "Display" => "Wet beriberi",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "238124008",
                "Display" => "Zinc deficiency",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "402486005",
                "Display" => "Zinc depletion syndrome",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1197718003",
                "Display" => "Adolescent rumination disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "722877006",
                "Display" => "Adult rumination syndrome of ingested food",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "56882008",
                "Display" => "Anorexia nervosa",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "722959000",
                "Display" => "Anorexia nervosa co-occurrent with dangerously low body weight",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "722960005",
                "Display" => "Anorexia nervosa co-occurrent with significantly low body weight",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "698695006",
                "Display" => "Anorexia nervosa in remission",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "63393005",
                "Display" => "Anorexia nervosa, binge-eating purging type",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "77675002",
                "Display" => "Anorexia nervosa, restricting type",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "231522009",
                "Display" => "Atypical anorexia nervosa",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "231523004",
                "Display" => "Atypical bulimia nervosa",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "700213005",
                "Display" => "Avoidant restrictive food intake disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "439960005",
                "Display" => "Binge eating disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "78004001",
                "Display" => "Bulimia nervosa",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "16270871000119105",
                "Display" => "Bulimia nervosa in full remission",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "16270831000119107",
                "Display" => "Bulimia nervosa in partial remission",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "698698008",
                "Display" => "Bulimia nervosa in remission",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "59645001",
                "Display" => "Bulimia nervosa, nonpurging type",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "32721004",
                "Display" => "Bulimia nervosa, purging type",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "723918000",
                "Display" => "Dangerously low body weight co-occurrent and due to anorexia nervosa of binge-eating purging type",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "723917005",
                "Display" => "Dangerously low body weight co-occurrent and due to anorexia nervosa of restricting type",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "426881004",
                "Display" => "Developmental delay in feeding",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "427469003",
                "Display" => "Eating disorder in remission",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "74142004",
                "Display" => "Feeding disorder of infancy OR early childhood",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "192016008",
                "Display" => "Non-organic infant feeding disturbance",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "192017004",
                "Display" => "Non-organic loss of appetite",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "870568002",
                "Display" => "Orthorexia nervosa",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "14077003",
                "Display" => "Pica",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "192631000",
                "Display" => "Pica of infancy and childhood",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1186723008",
                "Display" => "Prepubertal anorexia nervosa",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "192630004",
                "Display" => "Psychogenic feeding disorder of infancy and childhood",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "405788002",
                "Display" => "Psychogenic loss of appetite",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "275474009",
                "Display" => "Psychogenic overeating",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "37941009",
                "Display" => "Rumination disorder",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "36039004",
                "Display" => "Rumination disorder of infancy",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "249520001",
                "Display" => "Self-induced purging",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "248118000",
                "Display" => "Self-induced purging to lose weight",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "705001007",
                "Display" => "Self-induced vomiting to lose weight",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "723920002",
                "Display" => "Significantly low body weight co-occurrent and due to anorexia nervosa of binge-eating purging type",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "723919008",
                "Display" => "Significantly low body weight co-occurrent and due to anorexia nervosa of restricting type",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "231521002",
                "Display" => "Weight fixation",
                "Code System" => "http://snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "713989000",
                "Display" => "Able to abstain from drinking",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288919008",
                "Display" => "Able to chew",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288930006",
                "Display" => "Able to clear mouth of residue",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288895002",
                "Display" => "Able to control bolus of food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228339006",
                "Display" => "Able to control drinking",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289073007",
                "Display" => "Able to cut up food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288853006",
                "Display" => "Able to drink",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288994004",
                "Display" => "Able to drink from a bottle",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288859005",
                "Display" => "Able to drink from a feeder cup",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288865005",
                "Display" => "Able to drink using a straw",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288884008",
                "Display" => "Able to eat",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288889003",
                "Display" => "Able to eat certain food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289000006",
                "Display" => "Able to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289030003",
                "Display" => "Able to feed self with left hand",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289036009",
                "Display" => "Able to feed self with right hand",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289024003",
                "Display" => "Able to finger feed",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "307068005",
                "Display" => "Able to hold drinks",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288964005",
                "Display" => "Able to initiate swallowing reflex",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288988007",
                "Display" => "Able to latch on to breast for feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288907000",
                "Display" => "Able to move food in mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289080009",
                "Display" => "Able to perform breast-feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289012005",
                "Display" => "Able to place food in mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289086003",
                "Display" => "Able to position baby at breast for feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288924006",
                "Display" => "Able to project bolus of food into pharynx",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288901004",
                "Display" => "Able to retain food in mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288913009",
                "Display" => "Able to retrieve food from buccal sulcus",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288878005",
                "Display" => "Able to sip drink",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288969000",
                "Display" => "Able to spit",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288976005",
                "Display" => "Able to suck",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288982008",
                "Display" => "Able to suckle",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288936000",
                "Display" => "Able to swallow",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288947007",
                "Display" => "Able to swallow fluid",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288941008",
                "Display" => "Able to swallow food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "736828006",
                "Display" => "Able to swallow modified diet",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288958003",
                "Display" => "Able to swallow saliva",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "306774005",
                "Display" => "Able to swallow soft foods",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "306769002",
                "Display" => "Able to swallow solids",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288952002",
                "Display" => "Able to swallow thickened fluid",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288871004",
                "Display" => "Able to take drink to mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289006000",
                "Display" => "Able to take food to mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289042008",
                "Display" => "Able to use cutlery to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289067006",
                "Display" => "Able to use feeding aid",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289054008",
                "Display" => "Able to use fork to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289018009",
                "Display" => "Able to use hands to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289048007",
                "Display" => "Able to use knife and fork to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289061007",
                "Display" => "Able to use spoon to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "308658001",
                "Display" => "Abnormal eating pattern",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "51575000",
                "Display" => "Abnormal food appetite",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "717817006",
                "Display" => "Abscess of breast associated with childbirth with attachment difficulty",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "300939009",
                "Display" => "Abstinent alcoholic",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "89492000",
                "Display" => "Adipsia",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "704197006",
                "Display" => "Admits alcohol use",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1234773008",
                "Display" => "Aggression caused by ethanol",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "427013000",
                "Display" => "Alcohol consumption during pregnancy",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228317009",
                "Display" => "Alcoholic binges exceeding safe amounts",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228316000",
                "Display" => "Alcoholic binges exceeding sensible amounts",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "249473004",
                "Display" => "Altered appetite",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "212572003",
                "Display" => "Always eating",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289138007",
                "Display" => "Always has breakfast",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "249472009",
                "Display" => "Always hungry",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "249468005",
                "Display" => "Anorexia symptom",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "60818005",
                "Display" => "Aphagia",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "40757004",
                "Display" => "Aphagia algera",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "161825005",
                "Display" => "Appetite normal",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289163007",
                "Display" => "Appetite problem",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "161824009",
                "Display" => "Appetite symptom",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228361001",
                "Display" => "Ashamed of drinking",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "365979005",
                "Display" => "Attitude to drinking - finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "248134002",
                "Display" => "Aversion to food or drink",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "248136000",
                "Display" => "Aversion to particular drink",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "248135001",
                "Display" => "Aversion to particular food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160589000",
                "Display" => "Beer drinker",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228350009",
                "Display" => "Behavioral tolerance to alcohol",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "43464002",
                "Display" => "Bile pigment regurgitation",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228315001",
                "Display" => "Binge drinker",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1162387003",
                "Display" => "Binge eating behavior",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "439960005",
                "Display" => "Binge eating disorder",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169751003",
                "Display" => "Bottle changed to breast",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169998003",
                "Display" => "Bottle fed at 1 year",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169967000",
                "Display" => "Bottle fed at 10 days",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169978008",
                "Display" => "Bottle fed at 3 months",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169984006",
                "Display" => "Bottle fed at 6 months",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169972009",
                "Display" => "Bottle fed at 6 weeks",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169991009",
                "Display" => "Bottle fed at 9 months",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "412728002",
                "Display" => "Bottle fed at birth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "240300005",
                "Display" => "Bottle feeding problem in the newborn",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169747000",
                "Display" => "Bottle feeding started",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169748005",
                "Display" => "Bottle feeding stopped",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364767005",
                "Display" => "Breakfast routine - finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "170001007",
                "Display" => "Breast and supplement fed at 1 year",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169969002",
                "Display" => "Breast and supplement fed at 10 days",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169980002",
                "Display" => "Breast and supplement fed at 3 months",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169986008",
                "Display" => "Breast and supplement fed at 6 months",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169974005",
                "Display" => "Breast and supplement fed at 6 weeks",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169993007",
                "Display" => "Breast and supplement fed at 9 months",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169744007",
                "Display" => "Breast changed to bottle feed",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169741004",
                "Display" => "Breast fed",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "733896006",
                "Display" => "Breast fed and bottle fed",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169999006",
                "Display" => "Breast fed at 1 year",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169968005",
                "Display" => "Breast fed at 10 days",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169979000",
                "Display" => "Breast fed at 3 months",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "417268008",
                "Display" => "Breast fed at 4 months",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169985007",
                "Display" => "Breast fed at 6 months",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169973004",
                "Display" => "Breast fed at 6 weeks",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169992002",
                "Display" => "Breast fed at 9 months",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "412729005",
                "Display" => "Breast fed at birth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "240301009",
                "Display" => "Breastfeeding problem in the newborn",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169745008",
                "Display" => "Breastfeeding started",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169746009",
                "Display" => "Breastfeeding stopped",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1149253002",
                "Display" => "Breastfeeding temporarily discontinued",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169743001",
                "Display" => "Breastfeeding with supplement",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "249470001",
                "Display" => "Cannot face food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "102607009",
                "Display" => "Carbohydrate craving",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364831007",
                "Display" => "Catering source - finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "225524007",
                "Display" => "Chaotic eating",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228355004",
                "Display" => "Charged with drunk driving offence",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "84642008",
                "Display" => "Chronic regurgitation",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "248126008",
                "Display" => "Comfort eating",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "365970009",
                "Display" => "Company when drinking - finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "371078007",
                "Display" => "Compulsive eating pattern",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228356003",
                "Display" => "Convicted of drunk driving",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162542007",
                "Display" => "Cooks for himself or herself",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "717820003",
                "Display" => "Cracked nipple associated with childbirth with attachment difficulty",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228365005",
                "Display" => "Craving for alcohol",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "248132003",
                "Display" => "Craving for food or drink",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "225584005",
                "Display" => "Craving for non-food item",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "248133008",
                "Display" => "Craving for particular drink",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "192019001",
                "Display" => "Craving for particular food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "219006",
                "Display" => "Current drinker",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228319007",
                "Display" => "Daily drinker",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "64379006",
                "Display" => "Decrease in appetite",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1161000175101",
                "Display" => "Decreased alcohol consumption",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "230127002",
                "Display" => "Demand fed",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "413968004",
                "Display" => "Denies alcohol abuse",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "704198001",
                "Display" => "Denies alcohol use",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "722177009",
                "Display" => "Dependent for drinking",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "165222009",
                "Display" => "Dependent for feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364828006",
                "Display" => "Diet followed - finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "405241002",
                "Display" => "Dietary indiscretion",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169947009",
                "Display" => "Difficult to establish feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "714413008",
                "Display" => "Difficulty abstaining from drinking",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162020001",
                "Display" => "Difficulty chewing",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288934002",
                "Display" => "Difficulty clearing mouth of residue",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288899008",
                "Display" => "Difficulty controlling bolus of food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289078003",
                "Display" => "Difficulty cutting up food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288857007",
                "Display" => "Difficulty drinking",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288998001",
                "Display" => "Difficulty drinking from a bottle",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288863003",
                "Display" => "Difficulty drinking from feeder cup",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288869004",
                "Display" => "Difficulty drinking using a straw",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "110292000",
                "Display" => "Difficulty eating",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288893009",
                "Display" => "Difficulty eating certain foods",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "702581006",
                "Display" => "Difficulty eating due to breathlessness",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1217377009",
                "Display" => "Difficulty eating due to fatigue",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289004002",
                "Display" => "Difficulty feeding self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289034007",
                "Display" => "Difficulty feeding self with left hand",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289040000",
                "Display" => "Difficulty feeding self with right hand",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289028000",
                "Display" => "Difficulty finger feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "424712007",
                "Display" => "Difficulty following postpartum diet",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "423445003",
                "Display" => "Difficulty following prenatal diet",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228359005",
                "Display" => "Difficulty getting up after drinking",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "307071002",
                "Display" => "Difficulty holding drinks",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "206568009",
                "Display" => "Difficulty in feeding at breast",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288917005",
                "Display" => "Difficulty in retrieving food from buccal sulcus",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288967003",
                "Display" => "Difficulty initiating swallowing reflex",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288992000",
                "Display" => "Difficulty latching on to breast for feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288911006",
                "Display" => "Difficulty moving food in mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289084000",
                "Display" => "Difficulty performing breast-feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289016008",
                "Display" => "Difficulty placing food in mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289090001",
                "Display" => "Difficulty positioning baby at breast for feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288928009",
                "Display" => "Difficulty projecting bolus of food into pharynx",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288905008",
                "Display" => "Difficulty retaining food in mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288882007",
                "Display" => "Difficulty sipping drink",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288974008",
                "Display" => "Difficulty spitting",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288980000",
                "Display" => "Difficulty sucking",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288986006",
                "Display" => "Difficulty suckling",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288939007",
                "Display" => "Difficulty swallowing",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162025006",
                "Display" => "Difficulty swallowing fluid",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288945004",
                "Display" => "Difficulty swallowing food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "8801000175101",
                "Display" => "Difficulty swallowing pills",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288962009",
                "Display" => "Difficulty swallowing saliva",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "306778008",
                "Display" => "Difficulty swallowing soft foods",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162024005",
                "Display" => "Difficulty swallowing solids",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288956004",
                "Display" => "Difficulty swallowing thickened fluid",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288876009",
                "Display" => "Difficulty taking drink to mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289010002",
                "Display" => "Difficulty taking food to mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289046006",
                "Display" => "Difficulty using cutlery to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289071009",
                "Display" => "Difficulty using feeding aid",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289058006",
                "Display" => "Difficulty using fork to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289022004",
                "Display" => "Difficulty using hands to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289052007",
                "Display" => "Difficulty using knife and fork to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289065003",
                "Display" => "Difficulty using spoon to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1234777009",
                "Display" => "Disinhibition caused by ethanol",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1217378004",
                "Display" => "Distracted during eating",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "714423004",
                "Display" => "Does abstain from drinking",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288921003",
                "Display" => "Does chew",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288932003",
                "Display" => "Does clear mouth of residue",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288897005",
                "Display" => "Does control bolus of food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289076004",
                "Display" => "Does cut up food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288855004",
                "Display" => "Does drink",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288996002",
                "Display" => "Does drink from a bottle",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288861001",
                "Display" => "Does drink from a feeder cup",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288867002",
                "Display" => "Does drink using a straw",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288886005",
                "Display" => "Does eat",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288891006",
                "Display" => "Does eat certain food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289002003",
                "Display" => "Does feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289026001",
                "Display" => "Does finger feed",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "307069002",
                "Display" => "Does hold drinks",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288965006",
                "Display" => "Does initiate swallowing reflex",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288990008",
                "Display" => "Does latch on to breast for feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288909002",
                "Display" => "Does move food in mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "714857001",
                "Display" => "Does not abstain from drinking",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288922005",
                "Display" => "Does not chew",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288933008",
                "Display" => "Does not clear mouth of residue",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288898000",
                "Display" => "Does not control bolus of food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289077008",
                "Display" => "Does not cut up food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288856003",
                "Display" => "Does not drink",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288997006",
                "Display" => "Does not drink from a bottle",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288862008",
                "Display" => "Does not drink from feeder cup",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288868007",
                "Display" => "Does not drink using a straw",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288887001",
                "Display" => "Does not eat",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288892004",
                "Display" => "Does not eat certain food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289003008",
                "Display" => "Does not feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289027005",
                "Display" => "Does not finger feed",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "307070001",
                "Display" => "Does not hold drinks",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288966007",
                "Display" => "Does not initiate swallowing reflex",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "248125007",
                "Display" => "Does not know what food he or she wants",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288991007",
                "Display" => "Does not latch on to breast for feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288910007",
                "Display" => "Does not move food in mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289083006",
                "Display" => "Does not perform breast-feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289015007",
                "Display" => "Does not place food in mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289089005",
                "Display" => "Does not position baby at breast for feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288927004",
                "Display" => "Does not project bolus of food into pharynx",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288904007",
                "Display" => "Does not retain food in mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288916001",
                "Display" => "Does not retrieve food from buccal sulcus",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288881000",
                "Display" => "Does not sip drink",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288972007",
                "Display" => "Does not spit",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288979003",
                "Display" => "Does not suck",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288938004",
                "Display" => "Does not swallow",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288950005",
                "Display" => "Does not swallow fluid",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288944000",
                "Display" => "Does not swallow food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288961002",
                "Display" => "Does not swallow saliva",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "306777003",
                "Display" => "Does not swallow soft foods",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "306772009",
                "Display" => "Does not swallow solids",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288955000",
                "Display" => "Does not swallow thickened fluid",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288875008",
                "Display" => "Does not take drink to mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289009007",
                "Display" => "Does not take food to mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288985005",
                "Display" => "Does not to suckle",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289045005",
                "Display" => "Does not use cutlery to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289070005",
                "Display" => "Does not use feeding aid",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289057001",
                "Display" => "Does not use fork to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289021006",
                "Display" => "Does not use hands to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289051000",
                "Display" => "Does not use knife and fork to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289033001",
                "Display" => "Does not use left hand to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289039002",
                "Display" => "Does not use right hand to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289064004",
                "Display" => "Does not use spoon to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289014006",
                "Display" => "Does place food in mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289088002",
                "Display" => "Does position baby at breast for feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288926008",
                "Display" => "Does project bolus of food into pharynx",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288903001",
                "Display" => "Does retain food in mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288915002",
                "Display" => "Does retrieve food from buccal sulcus",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288880004",
                "Display" => "Does sip drink",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288971000",
                "Display" => "Does spit",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288978006",
                "Display" => "Does suck",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288984009",
                "Display" => "Does suckle",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288937009",
                "Display" => "Does swallow",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288949005",
                "Display" => "Does swallow fluid",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288943006",
                "Display" => "Does swallow food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288960001",
                "Display" => "Does swallow saliva",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "306776007",
                "Display" => "Does swallow soft foods",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "306771002",
                "Display" => "Does swallow solids",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288954001",
                "Display" => "Does swallow thickened fluid",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288874007",
                "Display" => "Does take drink to mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289008004",
                "Display" => "Does take food to mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289044009",
                "Display" => "Does use cutlery to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289069009",
                "Display" => "Does use feeding aid",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289056005",
                "Display" => "Does use fork to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289020007",
                "Display" => "Does use hands to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289050004",
                "Display" => "Does use knife and fork to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289032006",
                "Display" => "Does use left hand to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289038005",
                "Display" => "Does use right hand to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289063005",
                "Display" => "Does use spoon to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "249491009",
                "Display" => "Drink comes down nose",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "568171000005100",
                "Display" => "Drinker of alcohol before confirmation of pregnancy",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160588008",
                "Display" => "Drinker of hard liquor",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364778002",
                "Display" => "Drinking abilities - finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228326007",
                "Display" => "Drinking binge",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228323004",
                "Display" => "Drinking bout",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228327003",
                "Display" => "Drinking day",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "365969008",
                "Display" => "Drinking environment - finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228322009",
                "Display" => "Drinking episode",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "225578007",
                "Display" => "Drinking finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289154005",
                "Display" => "Drinking fluids normally",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "365968000",
                "Display" => "Drinking habits - finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228324005",
                "Display" => "Drinking session",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228336004",
                "Display" => "Drinking takes priority over family obligations",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228337008",
                "Display" => "Drinking takes priority over financial obligations",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228335000",
                "Display" => "Drinking takes priority over social obligations",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228312003",
                "Display" => "Drinks alcohol evenly through week",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228313008",
                "Display" => "Drinks alcohol unevenly through week",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "447087000",
                "Display" => "Drinks alcoholic cider",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228297007",
                "Display" => "Drinks alone",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228285006",
                "Display" => "Drinks at home",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228294000",
                "Display" => "Drinks at hotels",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228295004",
                "Display" => "Drinks at night clubs",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228286007",
                "Display" => "Drinks at other people's homes",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228293006",
                "Display" => "Drinks at restaurants",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228290009",
                "Display" => "Drinks at work",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160590009",
                "Display" => "Drinks beer and hard liquor",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228298002",
                "Display" => "Drinks in company",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228291008",
                "Display" => "Drinks in licensed premises",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228310006",
                "Display" => "Drinks in morning to get rid of hangover",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228292001",
                "Display" => "Drinks in public houses",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228287003",
                "Display" => "Drinks in public places",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228321002",
                "Display" => "Drinks on empty stomach",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160591008",
                "Display" => "Drinks wine",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228305007",
                "Display" => "Drinks with acquaintances",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228304006",
                "Display" => "Drinks with business associates",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228301003",
                "Display" => "Drinks with children",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228299005",
                "Display" => "Drinks with family",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228302005",
                "Display" => "Drinks with friends",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228300002",
                "Display" => "Drinks with spouse",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228306008",
                "Display" => "Drinks with strangers",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228303000",
                "Display" => "Drinks with work colleagues",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228354000",
                "Display" => "Drunk driving",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "442076002",
                "Display" => "Early satiety",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364786002",
                "Display" => "Eating abilities - finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "248113009",
                "Display" => "Eating behavior and appetite",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "225525008",
                "Display" => "Eating finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "225527000",
                "Display" => "Eating frequently",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "702970004",
                "Display" => "Eating habit unknown",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289149001",
                "Display" => "Eating normal",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "248124006",
                "Display" => "Eating problem",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364766001",
                "Display" => "Eating routine - finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364777007",
                "Display" => "Eating, feeding and drinking abilities - finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "248121003",
                "Display" => "Eats between meals",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "271551002",
                "Display" => "Eats convenience foods",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162545009",
                "Display" => "Eats in cafe or canteen",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162546005",
                "Display" => "Eats in fast food outlets",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162544008",
                "Display" => "Eats in restaurants",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "225526009",
                "Display" => "Eats irregularly",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289141003",
                "Display" => "Eats regularly",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162555008",
                "Display" => "Eats snacks frequently",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "161839005",
                "Display" => "Elderly feeding problem",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "82581004",
                "Display" => "Ex-drinker",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160585006",
                "Display" => "Ex-heavy drinker - (7-9u/day)",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160583004",
                "Display" => "Ex-light drinker - (1-2u/day)",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160584005",
                "Display" => "Ex-moderate drinker - (3-6u/d)",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "286857004",
                "Display" => "Ex-problem drinker",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160582009",
                "Display" => "Ex-trivial drinker - less than 1 unit/day",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160587003",
                "Display" => "Ex-very heavy drinker - greater than 9 units/day",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "102608004",
                "Display" => "Excessive appetite",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "267023007",
                "Display" => "Excessive eating - polyphagia",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "17173007",
                "Display" => "Excessive thirst",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1145307003",
                "Display" => "Exclusively breastfed",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228278007",
                "Display" => "Fairly heavy drinker",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "16985007",
                "Display" => "Fasting",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364811008",
                "Display" => "Feeding ability finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "129033007",
                "Display" => "Feeding assisted",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "274540003",
                "Display" => "Feeding difficulties and mismanagement",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289156007",
                "Display" => "Feeding finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "268467002",
                "Display" => "Feeding intention",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169644004",
                "Display" => "Feeding intention - bottle",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169643005",
                "Display" => "Feeding intention - breast",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169641007",
                "Display" => "Feeding intention - not known",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169642000",
                "Display" => "Feeding intention - unsure",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "299698007",
                "Display" => "Feeding poor",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "78164000",
                "Display" => "Feeding problem",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "161840007",
                "Display" => "Feeding problem due to illness",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "733341007",
                "Display" => "Feeding problem in adulthood",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "102609007",
                "Display" => "Feeding problem in child",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "161836003",
                "Display" => "Feeding problem symptom",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "72552008",
                "Display" => "Feeding problems in newborn",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "161837007",
                "Display" => "Feeds normally",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228364009",
                "Display" => "Feels afraid of being an alcoholic",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228363003",
                "Display" => "Feels drinking is out of control",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228358002",
                "Display" => "Feels effect of alcohol at work",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228362008",
                "Display" => "Feels should cut down drinking",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289161009",
                "Display" => "Finding of appetite",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289151002",
                "Display" => "Finding of drinking pattern",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289136006",
                "Display" => "Finding of eating pattern",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289158008",
                "Display" => "Finding of feeding pattern",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289143000",
                "Display" => "Finding of food aversion and cravings",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289152009",
                "Display" => "Finding of frequency of drinking",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289139004",
                "Display" => "Finding of frequency of eating",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289146008",
                "Display" => "Finding of frequency of infant feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364770009",
                "Display" => "Finding of infant feeding at 10 days",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289145007",
                "Display" => "Finding of infant feeding pattern",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "302118008",
                "Display" => "Finding of measures of oral fluid intake",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289162002",
                "Display" => "Finding of quantity of appetite",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289153004",
                "Display" => "Finding of quantity of drinking",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289142005",
                "Display" => "Finding of quantity of eating",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289140002",
                "Display" => "Finding of regularity of eating",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289150001",
                "Display" => "Finding of speed of drinking",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289157003",
                "Display" => "Finding of speed of feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364793003",
                "Display" => "Finding related to ability to chew",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364795005",
                "Display" => "Finding related to ability to clear mouth of residue",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364789009",
                "Display" => "Finding related to ability to control bolus of food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "365975004",
                "Display" => "Finding related to ability to control drinking",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364825009",
                "Display" => "Finding related to ability to cut up food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364779005",
                "Display" => "Finding related to ability to drink",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364810009",
                "Display" => "Finding related to ability to drink from bottle",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364780008",
                "Display" => "Finding related to ability to drink from feeder cup",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364781007",
                "Display" => "Finding related to ability to drink using straw",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364787006",
                "Display" => "Finding related to ability to eat",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364788001",
                "Display" => "Finding related to ability to eat certain food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364812001",
                "Display" => "Finding related to ability to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364817007",
                "Display" => "Finding related to ability to feed self with left hand",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364819005",
                "Display" => "Finding related to ability to feed self with right hand",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364816003",
                "Display" => "Finding related to ability to finger feed",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364784004",
                "Display" => "Finding related to ability to hold drinks",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364804009",
                "Display" => "Finding related to ability to initiate swallowing reflex",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364809004",
                "Display" => "Finding related to ability to latch on to breast for feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364791001",
                "Display" => "Finding related to ability to move food in mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364826005",
                "Display" => "Finding related to ability to perform breast-feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364814000",
                "Display" => "Finding related to ability to place food in mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364827001",
                "Display" => "Finding related to ability to position baby at breast for feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364794009",
                "Display" => "Finding related to ability to project bolus of food into pharynx",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364790000",
                "Display" => "Finding related to ability to retain food in mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364792008",
                "Display" => "Finding related to ability to retrieve food from buccal sulcus",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364782000",
                "Display" => "Finding related to ability to sip drink",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364805005",
                "Display" => "Finding related to ability to spit",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364806006",
                "Display" => "Finding related to ability to suck",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364808007",
                "Display" => "Finding related to ability to suckle",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364797002",
                "Display" => "Finding related to ability to swallow",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364801001",
                "Display" => "Finding related to ability to swallow fluid",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364798007",
                "Display" => "Finding related to ability to swallow food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364803003",
                "Display" => "Finding related to ability to swallow saliva",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364800000",
                "Display" => "Finding related to ability to swallow soft foods",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364799004",
                "Display" => "Finding related to ability to swallow solids",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364802008",
                "Display" => "Finding related to ability to swallow thickened fluid",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364783005",
                "Display" => "Finding related to ability to take drink to mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364813006",
                "Display" => "Finding related to ability to take food to mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364820004",
                "Display" => "Finding related to ability to use cutlery to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364824008",
                "Display" => "Finding related to ability to use feeding aid",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364822007",
                "Display" => "Finding related to ability to use fork to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364815004",
                "Display" => "Finding related to ability to use hands to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364821000",
                "Display" => "Finding related to ability to use knife and fork to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364823002",
                "Display" => "Finding related to ability to use spoon to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228273003",
                "Display" => "Finding relating to alcohol drinking behavior",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "230126006",
                "Display" => "Finding relating to infant feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "105522004",
                "Display" => "Food fads",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1179434000",
                "Display" => "Frequently eats alone",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "5917004",
                "Display" => "Geophagia",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "248131005",
                "Display" => "Greediness",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228320001",
                "Display" => "Habitual drinker",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "32553006",
                "Display" => "Hangover",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "12481000175105",
                "Display" => "Has access to alcohol",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228346002",
                "Display" => "Has no stratagem to control drinking",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "86933000",
                "Display" => "Heavy drinker",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160577002",
                "Display" => "Heavy drinker - 7-9u/day",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228325006",
                "Display" => "Heavy drinking session",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "55350005",
                "Display" => "Hungry",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1255269005",
                "Display" => "Hypothalamic adipsic hypernatremia syndrome",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "371105007",
                "Display" => "Hypoxia with feeding in newborn",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "424704004",
                "Display" => "Improper feeding schedule for age",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "276714005",
                "Display" => "Incoordinate swallowing in newborn",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "72405004",
                "Display" => "Increased appetite",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "249477003",
                "Display" => "Increased thirst",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "165224005",
                "Display" => "Independent feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "129903002",
                "Display" => "Ineffective infant feeding pattern",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "268472006",
                "Display" => "Infant bottle fed",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364776003",
                "Display" => "Infant feeding at 1 year - finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364772001",
                "Display" => "Infant feeding at 3 months - finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "417489001",
                "Display" => "Infant feeding at 4 months",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364773006",
                "Display" => "Infant feeding at 6 months - finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364771008",
                "Display" => "Infant feeding at 6 weeks - finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364775004",
                "Display" => "Infant feeding at 9 months - finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "412727007",
                "Display" => "Infant feeding at birth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "364769008",
                "Display" => "Infant feeding method - finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "161838002",
                "Display" => "Infant feeding problem",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "722884003",
                "Display" => "Infant gastrointestinal regurgitation",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "276716007",
                "Display" => "Infant not tolerating feeds",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169749002",
                "Display" => "Infant weaned",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "717816002",
                "Display" => "Infection of nipple associated with childbirth with attachment difficulty",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "80593000",
                "Display" => "Ingestion of foreign material",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "32941000119104",
                "Display" => "Ingestion of toxic substance",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "698879009",
                "Display" => "Intake of unsafe food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162552006",
                "Display" => "Irregular meal frequency",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162551004",
                "Display" => "Irregular meal times",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "783261004",
                "Display" => "Lifetime non-drinker of alcohol",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228277002",
                "Display" => "Light drinker",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160575005",
                "Display" => "Light drinker - 1-2u/day",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "441941000124104",
                "Display" => "Limited food acceptance",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "249479000",
                "Display" => "Little thirst",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "79890006",
                "Display" => "Loss of appetite",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228348001",
                "Display" => "Makes rules about drinking",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "43783005",
                "Display" => "Moderate drinker",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160576006",
                "Display" => "Moderate drinker - 3-6u/day",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "32939004",
                "Display" => "Morbid hunger",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "85023004",
                "Display" => "Nasal regurgitation",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "165223004",
                "Display" => "Needs help with feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "722934009",
                "Display" => "Neonatal difficulty in feeding at breast",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "37561006",
                "Display" => "Never thirsty",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "55331005",
                "Display" => "Newborn regurgitation of food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "249469002",
                "Display" => "No interest in food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "105542008",
                "Display" => "Non - drinker",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "105545005",
                "Display" => "Non-drinker for medical reasons",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "105543003",
                "Display" => "Non-drinker for personal reasons",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "105544009",
                "Display" => "Non-drinker for religious reasons",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "717818001",
                "Display" => "Nonpurulent mastitis associated with childbirth with attachment difficulty",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "69840006",
                "Display" => "Normal breast feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289148009",
                "Display" => "Normal infant feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289160005",
                "Display" => "Normal thirst",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "161035003",
                "Display" => "Not on a special diet",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228276006",
                "Display" => "Occasional drinker",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "408689001",
                "Display" => "Occasional overeating",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "170003005",
                "Display" => "On normal diet at 1 year",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169988009",
                "Display" => "On normal diet at 6 months",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169995000",
                "Display" => "On normal diet at 9 months",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "450819000",
                "Display" => "On nothing by mouth status",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "170002000",
                "Display" => "On solids at 1 year",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169981003",
                "Display" => "On solids at 3 months",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "449887008",
                "Display" => "On solids at 4 months",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169987004",
                "Display" => "On solids at 6 months",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169975006",
                "Display" => "On solids at 6 weeks",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "169994001",
                "Display" => "On solids at 9 months",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "449360002",
                "Display" => "On special diet",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "58424009",
                "Display" => "Overeating",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "206567004",
                "Display" => "Overfeeding in newborn",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228288008",
                "Display" => "Park drinker",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1252661009",
                "Display" => "Partner cooks food for subject",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "365973006",
                "Display" => "Pattern of alcohol consumption through week - finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "365972001",
                "Display" => "Pattern of drinking through day - finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "248123000",
                "Display" => "Pattern of overeating and vomiting",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228357007",
                "Display" => "Persistent effect of alcohol",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228351008",
                "Display" => "Physical tolerance to alcohol",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "373664004",
                "Display" => "Picky eater",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "272059005",
                "Display" => "Polyphagia symptom",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "276717003",
                "Display" => "Poor feeding of newborn",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "249493007",
                "Display" => "Posseting",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "248130006",
                "Display" => "Preoccupation with food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228281002",
                "Display" => "Problem drinker",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289155006",
                "Display" => "Problem with drinking fluid",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "405788002",
                "Display" => "Psychogenic loss of appetite",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228352001",
                "Display" => "Psychological tolerance to alcohol",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1234768002",
                "Display" => "Psychotic behavior caused by ethanol",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162554007",
                "Display" => "Rarely has breakfast",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "449279001",
                "Display" => "Rarely has evening meal",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "249478008",
                "Display" => "Reduced thirst",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "304528007",
                "Display" => "Refusal of feeds in infant",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "248129001",
                "Display" => "Refusal to eat in presence of others",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "789022006",
                "Display" => "Refusing fluids",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "105481005",
                "Display" => "Refusing food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "248128009",
                "Display" => "Refusing lumpy foods",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "248127004",
                "Display" => "Refusing solids",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162550003",
                "Display" => "Regularly eats 3 meals/day",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "302769004",
                "Display" => "Regurgitates after swallowing",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "398286002",
                "Display" => "Regurgitation - no aspiration detected",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "102622004",
                "Display" => "Regurgitation of food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "78104003",
                "Display" => "Regurgitation of gastric content",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1217374002",
                "Display" => "Restrained eating behavior",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "717819009",
                "Display" => "Retracted nipple associated with childbirth with attachment difficulty",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228353006",
                "Display" => "Reverse tolerance to alcohol",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "449006002",
                "Display" => "Routinely consumes majority of food intake at night",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "206565007",
                "Display" => "Rumination in newborn",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228332002",
                "Display" => "Salience of drink-related activities",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228280001",
                "Display" => "Secret drinker",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "7653001",
                "Display" => "Self-feeding deficit",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "16230791000119104",
                "Display" => "Sensory aversion to particular foods",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1179282009",
                "Display" => "Severe neurodevelopmental disorder with feeding difficulties, stereotypic hand movement, bilateral cataract",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "49415001",
                "Display" => "Slow feeding in newborn",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "28127009",
                "Display" => "Social drinker",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162541000",
                "Display" => "Spouse cooks food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160579004",
                "Display" => "Stopped drinking alcohol",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228289000",
                "Display" => "Street drinker",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "225579004",
                "Display" => "Taking oral fluids",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289159000",
                "Display" => "Thirst finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "249475006",
                "Display" => "Thirst symptom",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "365978002",
                "Display" => "Tolerance to alcohol - finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "1144522003",
                "Display" => "Tolerating diet",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "449894006",
                "Display" => "Tolerating normal diet",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "473358000",
                "Display" => "Tolerating oral fluid",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "266917007",
                "Display" => "Trivial drinker - <1u/day",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228341007",
                "Display" => "Unable to abstain from drinking",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288920002",
                "Display" => "Unable to chew",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288931005",
                "Display" => "Unable to clear mouth of residue",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288896001",
                "Display" => "Unable to control bolus of food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228340008",
                "Display" => "Unable to control drinking",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228342000",
                "Display" => "Unable to control drinking once started",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228343005",
                "Display" => "Unable to control spontaneous drinking bouts",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289074001",
                "Display" => "Unable to cut up food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288854000",
                "Display" => "Unable to drink",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288995003",
                "Display" => "Unable to drink from a bottle",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288860000",
                "Display" => "Unable to drink from a feeder cup",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288866006",
                "Display" => "Unable to drink using a straw",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288885009",
                "Display" => "Unable to eat",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288890007",
                "Display" => "Unable to eat certain food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289001005",
                "Display" => "Unable to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289031004",
                "Display" => "Unable to feed self with left hand",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289037000",
                "Display" => "Unable to feed self with right hand",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289025002",
                "Display" => "Unable to finger feed",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "249286006",
                "Display" => "Unable to hold drinks",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "249487004",
                "Display" => "Unable to initiate swallowing",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288989004",
                "Display" => "Unable to latch on to breast for feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288908005",
                "Display" => "Unable to move food in mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289081008",
                "Display" => "Unable to perform breast-feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289013000",
                "Display" => "Unable to place food in mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289087007",
                "Display" => "Unable to position baby at breast for feeding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288925007",
                "Display" => "Unable to project bolus of food into pharynx",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288902006",
                "Display" => "Unable to retain food in mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288914003",
                "Display" => "Unable to retrieve food from buccal sulcus",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288879002",
                "Display" => "Unable to sip drink",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288970004",
                "Display" => "Unable to spit",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228344004",
                "Display" => "Unable to stop drinking before intoxication",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288977001",
                "Display" => "Unable to suck",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288983003",
                "Display" => "Unable to suckle",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "249486008",
                "Display" => "Unable to swallow",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288948002",
                "Display" => "Unable to swallow fluid",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288942001",
                "Display" => "Unable to swallow food",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288959006",
                "Display" => "Unable to swallow saliva",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "306775006",
                "Display" => "Unable to swallow soft foods",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "306770001",
                "Display" => "Unable to swallow solids",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "702551003",
                "Display" => "Unable to swallow tablet",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288953007",
                "Display" => "Unable to swallow thickened fluid",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "288873001",
                "Display" => "Unable to take drink to mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289007009",
                "Display" => "Unable to take food to mouth",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289043003",
                "Display" => "Unable to use cutlery to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289068001",
                "Display" => "Unable to use feeding aid",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289055009",
                "Display" => "Unable to use fork to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289019001",
                "Display" => "Unable to use hands to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289049004",
                "Display" => "Unable to use knife and fork to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "289062000",
                "Display" => "Unable to use spoon to feed self",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "206566008",
                "Display" => "Underfeeding in newborn",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228334001",
                "Display" => "Undue priority given to drink-related activities",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "10939881000119105",
                "Display" => "Unhealthy alcohol drinking behavior",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "365976003",
                "Display" => "Use of stratagems to control drinking - finding",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228347006",
                "Display" => "Uses stratagems to control drinking",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "162553001",
                "Display" => "Usually has breakfast",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228279004",
                "Display" => "Very heavy drinker",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "160578007",
                "Display" => "Very heavy drinker - greater than 9 units/day",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ],
            [
                "Code" => "228314002",
                "Display" => "Weekend drinker",
                "Code System" => "http=>//snomed.info/sct",
                "Keterangan" => ""
            ]
        ];

        foreach ($datas as $key => $data) {
            MasterConsultationSnomedCT::updateOrCreate([
                'code' => $data['Code'],
            ], [
                'display' => $data['Display'],
                'code_system' => $data['Code System'],
                'keterangan' => $data['Keterangan']
            ]);
        }
    }
}

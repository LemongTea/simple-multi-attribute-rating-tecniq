<?php
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function rupiah($angka) { return 'Rp ' . number_format((float)$angka, 0, ',', '.'); }
function redirect($url) { header('Location: ' . $url); exit; }
function active($page, $current) { return $page === $current ? 'bg-blue-600 text-white' : 'text-slate-700 hover:bg-slate-100'; }

function getKriteria(PDO $pdo): array {
    return $pdo->query("SELECT * FROM kriteria ORDER BY kode ASC")->fetchAll();
}

function calculateSmart(PDO $pdo): array {
    $kriteria = getKriteria($pdo);
    $alternatif = $pdo->query("SELECT * FROM alternatif ORDER BY kode ASC")->fetchAll();
    $totalBobot = array_sum(array_map(fn($k) => (float)$k['bobot'], $kriteria));
    $normalizedWeights = [];
    foreach ($kriteria as $k) {
        $normalizedWeights[$k['kode']] = $totalBobot > 0 ? ((float)$k['bobot'] / $totalBobot) : 0;
    }

    $minMax = [];
    foreach ($kriteria as $k) {
        $col = strtolower($k['kode']);
        $values = array_map(fn($a) => (float)$a[$col], $alternatif);
        $minMax[$k['kode']] = [
            'min' => count($values) ? min($values) : 0,
            'max' => count($values) ? max($values) : 0,
        ];
    }

    $rows = [];
    foreach ($alternatif as $a) {
        $utilities = [];
        $weighted = [];
        $total = 0;
        foreach ($kriteria as $k) {
            $kode = $k['kode'];
            $col = strtolower($kode);
            $value = (float)$a[$col];
            $min = $minMax[$kode]['min'];
            $max = $minMax[$kode]['max'];
            $den = $max - $min;
            if ($den == 0) {
                $u = 0;
            } elseif ($k['atribut'] === 'cost') {
                $u = ($max - $value) / $den;
            } else {
                $u = ($value - $min) / $den;
            }
            $w = $u * ($normalizedWeights[$kode] ?? 0);
            $utilities[$kode] = $u;
            $weighted[$kode] = $w;
            $total += $w;
        }
        $rows[] = [
            'alternatif' => $a,
            'utility' => $utilities,
            'weighted' => $weighted,
            'nilai_akhir' => $total,
        ];
    }

    usort($rows, fn($x, $y) => $y['nilai_akhir'] <=> $x['nilai_akhir']);
    foreach ($rows as $i => &$row) { $row['ranking'] = $i + 1; }

    return [
        'kriteria' => $kriteria,
        'alternatif' => $alternatif,
        'total_bobot' => $totalBobot,
        'normalisasi_bobot' => $normalizedWeights,
        'minmax' => $minMax,
        'ranking' => $rows,
    ];
}

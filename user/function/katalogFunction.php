<?php
function resolveCoverPath(string $cover): string
{
    $clean = ltrim(str_replace('\\', '/', trim($cover)), '/');
    if ($clean === '') {
        return 'user/template/images/gallery/gallery-01.jpg';
    }
    if (strpos($clean, 'uploads/') === 0) {
        return $clean;
    }
    return 'uploads/' . $clean;
}

function getKatalogBuku(mysqli $db): array
{
    $sql = "SELECT id, judul, sampul FROM buku ORDER BY id DESC";
    $res = $db->query($sql);
    if (!$res) {
        return [];
    }

    $items = [];
    while ($row = $res->fetch_assoc()) {
        $items[] = [
            'id'    => $row['id'] ?? null,
            'judul' => (string) ($row['judul'] ?? 'Buku'),
            'src'   => resolveCoverPath((string) ($row['cover'] ?? '')),
        ];
    }

    return $items;
}

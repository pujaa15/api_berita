<?php

include "./koneksi.php";

header("Content-Type: application/json");

$method = $_SERVER['REQUEST_METHOD'];

switch ($method) {
    case 'GET':
        $result = $koneksi->query("SELECT * FROM berita");
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            $rows[] = $row;
        }

        echo json_encode($rows);
        
        break;

    case 'POST':
        $data = json_decode(file_get_contents('php://input'), true);

        $judul = $koneksi->real_escape_string($data['judul']);
        $konten = $koneksi->real_escape_string($data['konten']);

        $sql = "INSERT INTO berita (judul, konten) VALUES('$judul', '$konten')";

        if ($koneksi->query($sql)) {
            echo json_encode([
                "success" => true,
                "message" => "Berita berhasil dipublikasikan",
                "data"    => $data
            ]);
        } else {
            echo json_decode([
                "success" => false,
                "message" => "Berita gagal dipublikasikan",
            ]);
        }

        break;
    
    case 'PUT':
        $data = json_decode(file_get_contents('php://input'), true);

        $id     = (int) $data['id'];
        $judul  = $koneksi->real_escape_string($data['judul']);
        $konten = $koneksi->real_escape_string($data['konten']);

        $sql = "UPDATE berita SET judul='$judul', konten='$konten' WHERE id=$id";

        if ($koneksi->query($sql)) {
            echo json_encode([
                "success" => true,
                "message" => "Berita berhasil diperbarui",
                "data"    => $data
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Berita gagal diperbarui",
            ]);
        }

        break;

    case 'DELETE':
        $data = json_decode(file_get_contents('php://input'), true);

        $id = (int) $data['id'];

        $sql = "DELETE FROM berita WHERE id=$id";

        if ($koneksi->query($sql)) {
            echo json_encode([
                "success" => true,
                "message" => "Berita berhasil dihapus"
            ]);
        } else {
            echo json_encode([
                "success" => false,
                "message" => "Berita gagal dihapus",
            ]);
        }

        break;

    default:
        echo json_encode([
            "success" => false,
            "message" => "Method tidak dikenali"
        ]);
        break;
}
?>
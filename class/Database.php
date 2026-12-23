<?php
// Class Database berbasis MySQLi (Modul Praktikum 10, bagian 5.2).
// Semua operasi yang menerima input memakai prepared statement.
class Database {
    protected $conn;

    public function __construct() {
        require __DIR__ . '/../config.php';
        $this->conn = new mysqli(
            $config["host"],
            $config["username"],
            $config["password"],
            $config["db_name"],
            $config["port"] ?? 3306
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    public function query($sql) {
        return $this->conn->query($sql);
    }

    public function getAllUsers() {
        $result = $this->conn->query("SELECT id, nama, email FROM users");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function insertUser($nama, $email) {
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $nama, $email);
        return $stmt->execute();
    }

    public function deleteUser($id) {
        $stmt = $this->conn->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // --- Praktikum 11: perluasan untuk autentikasi ---

    public function findUserByEmail($email) {
        $sql = "SELECT id, nama, email,";
        $sql .= " password_hash, role";
        $sql .= " FROM users WHERE email = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function registerUser($nama, $email, $pass, $role = 'user') {
        // Hashing dilakukan DI SINI, satu kali saja (lihat README:
        // "Perbaikan terhadap modul" no. 1 — jangan hash di handler).
        $hash = password_hash($pass, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (nama, email,";
        $sql .= " password_hash, role) VALUES (?, ?, ?, ?)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssss", $nama, $email, $hash, $role);
        return $stmt->execute();
    }

    // --- Praktikum 10: operasi artikel (Latihan C) ---

    public function getAllArtikel() {
        $result = $this->conn->query(
            "SELECT id, judul, isi, created_at FROM artikel ORDER BY created_at DESC, id DESC"
        );
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getArtikelById($id) {
        $stmt = $this->conn->prepare(
            "SELECT id, judul, isi, created_at FROM artikel WHERE id = ? LIMIT 1"
        );
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function insertArtikel($judul, $isi) {
        $stmt = $this->conn->prepare(
            "INSERT INTO artikel (judul, isi) VALUES (?, ?)"
        );
        $stmt->bind_param("ss", $judul, $isi);
        return $stmt->execute();
    }

    public function updateArtikel($id, $judul, $isi) {
        $stmt = $this->conn->prepare(
            "UPDATE artikel SET judul = ?, isi = ? WHERE id = ?"
        );
        $stmt->bind_param("ssi", $judul, $isi, $id);
        return $stmt->execute();
    }

    public function deleteArtikel($id) {
        $stmt = $this->conn->prepare("DELETE FROM artikel WHERE id = ?");
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    // Praktikum 13: pencarian + pagination AJAX.
    // LIKE wildcard dari input pengguna di-escape agar % dan _ diperlakukan
    // sebagai karakter biasa. LIMIT/OFFSET tetap prepared statement.
    public function searchArtikel($keyword, $page, $perPage) {
        $escaped = str_replace(['!', '%', '_'], ['!!', '!%', '!_'], $keyword);
        $like = '%' . $escaped . '%';
        $offset = ($page - 1) * $perPage;

        $countStmt = $this->conn->prepare(
            "SELECT COUNT(*) AS total FROM artikel WHERE judul LIKE ? ESCAPE '!'"
        );
        $countStmt->bind_param("s", $like);
        $countStmt->execute();
        $total = (int)$countStmt->get_result()->fetch_assoc()['total'];
        $countStmt->close();

        $stmt = $this->conn->prepare(
            "SELECT id, judul, isi, created_at FROM artikel " .
            "WHERE judul LIKE ? ESCAPE '!' " .
            "ORDER BY created_at DESC, id DESC LIMIT ? OFFSET ?"
        );
        $stmt->bind_param("sii", $like, $perPage, $offset);
        $stmt->execute();
        $items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        return ['items' => $items, 'total' => $total];
    }

    public function close() {
        $this->conn->close();
    }
}

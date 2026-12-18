<?php
/**
 * Class Database - mengelola koneksi MySQLi dan operasi data.
 * Semua nilai dari pengguna dikirim lewat prepared statement.
 * Nama tabel/kolom tidak bisa diparameterkan, jadi dibatasi lewat
 * whitelist tabel dan pengecekan pola identifier.
 */
class Database
{
    protected $conn;

    // Tabel yang boleh dipakai class ini
    private $allowedTables = ["data_barang", "users"];

    public function __construct()
    {
        require __DIR__ . '/../config.php';

        mysqli_report(MYSQLI_REPORT_OFF);
        $this->conn = @new mysqli(
            $config["host"], $config["username"],
            $config["password"], $config["db_name"]
        );

        if ($this->conn->connect_error) {
            error_log($this->conn->connect_error);
            throw new RuntimeException("Koneksi database gagal.");
        }
        $this->conn->set_charset("utf8mb4");
    }

    // ---------- helper internal ----------

    private function table($table)
    {
        if (!in_array($table, $this->allowedTables, true)) {
            throw new InvalidArgumentException("Tabel tidak diizinkan.");
        }
        return "`" . $table . "`";
    }

    private function column($col)
    {
        if (!preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $col)) {
            throw new InvalidArgumentException("Nama kolom tidak valid.");
        }
        return "`" . $col . "`";
    }

    private function types(array $values)
    {
        $types = "";
        foreach ($values as $v) {
            $types .= is_int($v) ? "i" : (is_float($v) ? "d" : "s");
        }
        return $types;
    }

    // ---------- operasi umum ----------

    public function query($sql)
    {
        return $this->conn->query($sql);
    }

    /** Ambil semua baris dari tabel (urut berdasarkan kolom $orderBy). */
    public function getAll($table, $orderBy = null)
    {
        $sql = "SELECT * FROM " . $this->table($table);
        if ($orderBy !== null) {
            $sql .= " ORDER BY " . $this->column($orderBy);
        }
        $result = $this->conn->query($sql);
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    /** Ambil satu baris berdasarkan primary key. */
    public function getById($table, $pk, $id)
    {
        $sql = "SELECT * FROM " . $this->table($table) . " WHERE " . $this->column($pk) . " = ? LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $row = $stmt->get_result()->fetch_assoc();
        $stmt->close();
        return $row ?: null;
    }

    /** INSERT dari array asosiatif kolom => nilai. */
    public function insert($table, array $data)
    {
        $cols = array_map([$this, 'column'], array_keys($data));
        $marks = implode(", ", array_fill(0, count($data), "?"));
        $sql = "INSERT INTO " . $this->table($table) . " (" . implode(", ", $cols) . ") VALUES (" . $marks . ")";
        $values = array_values($data);
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($this->types($values), ...$values);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /** UPDATE baris berdasarkan primary key. */
    public function update($table, $pk, $id, array $data)
    {
        $set = [];
        foreach (array_keys($data) as $col) {
            $set[] = $this->column($col) . " = ?";
        }
        $sql = "UPDATE " . $this->table($table) . " SET " . implode(", ", $set)
            . " WHERE " . $this->column($pk) . " = ?";
        $values = array_values($data);
        $values[] = (int)$id;
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param($this->types($values), ...$values);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    /** DELETE baris berdasarkan primary key. */
    public function delete($table, $pk, $id)
    {
        $sql = "DELETE FROM " . $this->table($table) . " WHERE " . $this->column($pk) . " = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $id);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    // ---------- method khusus tabel users (contoh modul) ----------

    public function getAllUsers()
    {
        return $this->getAll("users", "id");
    }

    public function insertUser($nama, $email)
    {
        return $this->insert("users", ["nama" => $nama, "email" => $email]);
    }

    public function deleteUser($id)
    {
        return $this->delete("users", "id", $id);
    }

    // ---------- Praktikum 11: autentikasi ----------

    /** Ambil satu pengguna berdasarkan email (null jika tidak ada). */
    public function findUserByEmail($email)
    {
        $stmt = $this->conn->prepare(
            "SELECT id, nama, email, password_hash, role
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc() ?: null;
        $stmt->close();
        return $row;
    }

    /** Simpan pengguna baru. Role selalu 'user' (admin hanya lewat database). */
    public function registerUser($nama, $email, $passwordHash)
    {
        $role = "user";
        $stmt = $this->conn->prepare(
            "INSERT INTO users (nama, email, password_hash, role)
             VALUES (?, ?, ?, ?)"
        );
        $stmt->bind_param("ssss", $nama, $email, $passwordHash, $role);
        $ok = $stmt->execute();
        $stmt->close();
        return $ok;
    }

    public function close()
    {
        $this->conn->close();
    }
}

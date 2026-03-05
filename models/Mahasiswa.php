<?php
class Mahasiswa {
    private $conn;
    private $table_name = 'mahasiswa';
    public  $id, $nama, $npm, $jurusan;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function read() {
        $q = "SELECT * FROM " . $this->table_name . " ORDER BY id DESC";
        $s = $this->conn->prepare($q);
        $s->execute();
        return $s;
    }

    public function create() {
        $q = "INSERT INTO " . $this->table_name
           . " (npm, nama, jurusan) VALUES (?, ?, ?)";
        $s = $this->conn->prepare($q);
        return $s->execute([$this->npm, $this->nama, $this->jurusan]);
    }

    public function update() {
        $q = "UPDATE " . $this->table_name
           . " SET npm=?, nama=?, jurusan=? WHERE id=?";
        $s = $this->conn->prepare($q);
        return $s->execute([$this->npm, $this->nama, $this->jurusan, $this->id]);
    }

    public function delete() {
        $q = "DELETE FROM " . $this->table_name . " WHERE id=?";
        $s = $this->conn->prepare($q);
        return $s->execute([$this->id]);
    }
}
?>

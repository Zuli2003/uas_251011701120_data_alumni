<?php
class Alumni {
    private $conn;
    private $table_name = "alumni";

    public function __construct($db) {
        $this->conn = $db;
    }

    // READ & SEARCHING
    public function read($search = "") {
        if(!empty($search)) {
            $query = "SELECT * FROM " . $this->table_name . " WHERE nama_lengkap LIKE :search OR nim LIKE :search ORDER BY tahun_lulus DESC";
            $stmt = $this->conn->prepare($query);
            $search_term = "%{$search}%";
            $stmt->bindParam(":search", $search_term);
        } else {
            $query = "SELECT * FROM " . $this->table_name . " ORDER BY tahun_lulus DESC";
            $stmt = $this->conn->prepare($query);
        }
        $stmt->execute();
        return $stmt;
    }

    // CREATE DATA + VALIDASI FILE UPLOAD
    public function create($nim, $nama, $angkatan, $email, $status, $lulus, $file) {
        if(empty($nim) || empty($nama) || empty($angkatan) || empty($email) || empty($lulus)) {
            return "Semua field input wajib diisi!";
        }

        $file_name = "default.png";
        if(!empty($file["name"])) {
            $target_dir = "uploads/";
            $file_name = time() . "_" . basename($file["name"]);
            $target_file = $target_dir . $file_name;
            $file_type = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

            if($file_type != "jpg" && $file_type != "jpeg" && $file_type != "png") {
                return "Hanya format gambar JPG, JPEG, dan PNG yang diizinkan!";
            }
            move_uploaded_file($file["tmp_name"], $target_file);
        }

        $query = "INSERT INTO " . $this->table_name . " (nim, nama_lengkap, angkatan, email, status_kerja, tahun_lulus, foto_alumni) 
                  VALUES (:nim, :nama, :angkatan, :email, :status, :lulus, :foto)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nim", $nim);
        $stmt->bindParam(":nama", $nama);
        $stmt->bindParam(":angkatan", $angkatan);
        $stmt->bindParam(":email", $email);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":lulus", $lulus);
        $stmt->bindParam(":foto", $file_name);

        return $stmt->execute() ? true : "Gagal menyimpan data alumni.";
    }

    // DELETE DATA
    public function delete($nim) {
        $query = "DELETE FROM " . $this->table_name . " WHERE nim = :nim";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":nim", $nim);
        return $stmt->execute();
    }
}
?>
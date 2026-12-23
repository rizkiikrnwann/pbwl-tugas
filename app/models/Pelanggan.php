<?php

namespace App\Models;

use App\Core\Model;

class Pelanggan extends Model
{
	public function tampil()
	{
		$sql = "SELECT * FROM tb_pelanggan";
		$stmt = $this->db->prepare($sql);
		$stmt->execute();

		return $this->selects($stmt);
	}

	public function simpan()
	{
		$pelanggan_nama = $_POST['pelanggan_nama'];
		$pelanggan_telepon = $_POST['pelanggan_telepon'];
		$pelanggan_alamat = $_POST['pelanggan_alamat'];

		$sql = "INSERT INTO tb_pelanggan SET pelanggan_nama=:pelanggan_nama, pelanggan_telepon=:pelanggan_telepon, pelanggan_alamat=:pelanggan_alamat";
		$stmt = $this->db->prepare($sql);
		$stmt->bindParam(":pelanggan_nama", $pelanggan_nama);
		$stmt->bindParam(":pelanggan_telepon", $pelanggan_telepon);
		$stmt->bindParam(":pelanggan_alamat", $pelanggan_alamat);
		$stmt->execute();
	}

	public function edit($id)
	{
		$sql = "SELECT * FROM tb_pelanggan WHERE pelanggan_id=:pelanggan_id";
		$stmt = $this->db->prepare($sql);
		$stmt->bindParam(":pelanggan_id", $id);
		$stmt->execute();

		return $this->select($stmt);
	}

	public function update()
	{
		$pelanggan_nama = $_POST['pelanggan_nama'];
		$pelanggan_telepon = $_POST['pelanggan_telepon'];
		$pelanggan_alamat = $_POST['pelanggan_alamat'];
		$pelanggan_id = $_POST['pelanggan_id'];

		$sql = "UPDATE tb_pelanggan SET pelanggan_nama=:pelanggan_nama, pelanggan_telepon=:pelanggan_telepon, pelanggan_alamat=:pelanggan_alamat WHERE pelanggan_id=:pelanggan_id";
		$stmt = $this->db->prepare($sql);
		$stmt->bindParam(":pelanggan_nama", $pelanggan_nama);
		$stmt->bindParam(":pelanggan_telepon", $pelanggan_telepon);
		$stmt->bindParam(":pelanggan_alamat", $pelanggan_alamat);
		$stmt->bindParam(":pelanggan_id", $pelanggan_id);
		$stmt->execute();
	}

	public function delete($id)
	{
		$sql = "DELETE FROM tb_pelanggan WHERE pelanggan_id=:pelanggan_id";
		$stmt = $this->db->prepare($sql);
		$stmt->bindParam(":pelanggan_id", $id);
		$stmt->execute();
	}
}

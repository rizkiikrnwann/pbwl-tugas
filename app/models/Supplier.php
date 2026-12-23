<?php

namespace App\Models;

use App\Core\Model;

class Supplier extends Model
{
	public function tampil()
	{
		$sql = "SELECT * FROM tb_supplier";
		$stmt = $this->db->prepare($sql);
		$stmt->execute();

		return $this->selects($stmt);
	}

	public function simpan()
	{
		$supplier_nama = $_POST['supplier_nama'];
		$supplier_kontak = $_POST['supplier_kontak'];
		$supplier_alamat = $_POST['supplier_alamat'];

		$sql = "INSERT INTO tb_supplier SET supplier_nama=:supplier_nama, supplier_kontak=:supplier_kontak, supplier_alamat=:supplier_alamat";
		$stmt = $this->db->prepare($sql);
		$stmt->bindParam(":supplier_nama", $supplier_nama);
		$stmt->bindParam(":supplier_kontak", $supplier_kontak);
		$stmt->bindParam(":supplier_alamat", $supplier_alamat);
		$stmt->execute();
	}

	public function edit($id)
	{
		$sql = "SELECT * FROM tb_supplier WHERE supplier_id=:supplier_id";
		$stmt = $this->db->prepare($sql);
		$stmt->bindParam(":supplier_id", $id);
		$stmt->execute();

		return $this->select($stmt);
	}

	public function update()
	{
		$supplier_nama = $_POST['supplier_nama'];
		$supplier_kontak = $_POST['supplier_kontak'];
		$supplier_alamat = $_POST['supplier_alamat'];
		$supplier_id = $_POST['supplier_id'];

		$sql = "UPDATE tb_supplier SET supplier_nama=:supplier_nama, supplier_kontak=:supplier_kontak, supplier_alamat=:supplier_alamat WHERE supplier_id=:supplier_id";
		$stmt = $this->db->prepare($sql);
		$stmt->bindParam(":supplier_nama", $supplier_nama);
		$stmt->bindParam(":supplier_kontak", $supplier_kontak);
		$stmt->bindParam(":supplier_alamat", $supplier_alamat);
		$stmt->bindParam(":supplier_id", $supplier_id);
		$stmt->execute();
	}

	public function delete($id)
	{
		$sql = "DELETE FROM tb_supplier WHERE supplier_id=:supplier_id";
		$stmt = $this->db->prepare($sql);
		$stmt->bindParam(":supplier_id", $id);
		$stmt->execute();
	}
}

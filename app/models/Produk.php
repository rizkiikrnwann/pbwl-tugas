<?php

namespace App\Models;

use App\Core\Model;

class Produk extends Model
{
	public function tampil()
	{
		$sql = "SELECT * FROM tb_produk";
		$stmt = $this->db->prepare($sql);
		$stmt->execute();

		return $this->selects($stmt);
	}

	public function simpan()
	{
		$produk_kode = $_POST['produk_kode'];
		$produk_nama = $_POST['produk_nama'];
		$produk_ukuran = $_POST['produk_ukuran'];
		$produk_harga = $_POST['produk_harga'];
		$produk_stok = $_POST['produk_stok'];

		$sql = "INSERT INTO tb_produk SET produk_kode=:produk_kode, produk_nama=:produk_nama, produk_ukuran=:produk_ukuran, produk_harga=:produk_harga, produk_stok=:produk_stok";
		$stmt = $this->db->prepare($sql);
		$stmt->bindParam(":produk_kode", $produk_kode);
		$stmt->bindParam(":produk_nama", $produk_nama);
		$stmt->bindParam(":produk_ukuran", $produk_ukuran);
		$stmt->bindParam(":produk_harga", $produk_harga);
		$stmt->bindParam(":produk_stok", $produk_stok);
		$stmt->execute();
	}

	public function edit($id)
	{
		$sql = "SELECT * FROM tb_produk WHERE produk_id=:produk_id";
		$stmt = $this->db->prepare($sql);
		$stmt->bindParam(":produk_id", $id);
		$stmt->execute();

		return $this->select($stmt);
	}

	public function update()
	{
		$produk_kode = $_POST['produk_kode'];
		$produk_nama = $_POST['produk_nama'];
		$produk_ukuran = $_POST['produk_ukuran'];
		$produk_harga = $_POST['produk_harga'];
		$produk_stok = $_POST['produk_stok'];
		$produk_id = $_POST['produk_id'];

		$sql = "UPDATE tb_produk SET produk_kode=:produk_kode, produk_nama=:produk_nama, produk_ukuran=:produk_ukuran, produk_harga=:produk_harga, produk_stok=:produk_stok WHERE produk_id=:produk_id";
		$stmt = $this->db->prepare($sql);
		$stmt->bindParam(":produk_kode", $produk_kode);
		$stmt->bindParam(":produk_nama", $produk_nama);
		$stmt->bindParam(":produk_ukuran", $produk_ukuran);
		$stmt->bindParam(":produk_harga", $produk_harga);
		$stmt->bindParam(":produk_stok", $produk_stok);
		$stmt->bindParam(":produk_id", $produk_id);
		$stmt->execute();
	}

	public function delete($id)
	{
		$sql = "DELETE FROM tb_produk WHERE produk_id=:produk_id";
		$stmt = $this->db->prepare($sql);
		$stmt->bindParam(":produk_id", $id);
		$stmt->execute();
	}
}

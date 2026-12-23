<?php

namespace App\Models;

use App\Core\Model;

class Dashboard extends Model
{
	public function ringkasan()
	{
		$data = [];

		$data['produk'] = $this->hitung("SELECT COUNT(*) AS total FROM tb_produk");
		$data['stok'] = $this->hitung("SELECT COALESCE(SUM(produk_stok), 0) AS total FROM tb_produk");
		$data['pelanggan'] = $this->hitung("SELECT COUNT(*) AS total FROM tb_pelanggan");
		$data['supplier'] = $this->hitung("SELECT COUNT(*) AS total FROM tb_supplier");

		return $data;
	}

	private function hitung($sql)
	{
		$stmt = $this->db->prepare($sql);
		$stmt->execute();
		$row = $this->select($stmt);

		return $row['total'];
	}
}

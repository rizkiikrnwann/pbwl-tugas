<?php

namespace App\Controllers;

use App\Core\Controller;

class Index extends Controller
{
	public function index()
	{
		$produk = new \App\Models\Produk();
		$data['rows'] = $produk->tampil();
		$this->guest('index/index', $data);
	}
}

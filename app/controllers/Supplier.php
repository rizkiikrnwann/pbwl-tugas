<?php

namespace App\Controllers;

use App\Core\Controller;

class Supplier extends Controller
{
	public object $model;

	public function __construct()
	{
		$this->model = new \App\Models\Supplier();
	}

	public function index()
	{
		$data['rows'] = $this->model->tampil();
		$this->dashboard('supplier/index', $data);
	}

	public function input()
	{
		$this->dashboard('supplier/input');
	}

	public function simpan()
	{
		$this->model->simpan();
		header('location:' . URL . '/supplier');
	}

	public function edit($id)
	{
		$data['row'] = $this->model->edit($id);
		$this->dashboard('supplier/edit', $data);
	}

	public function update()
	{
		$this->model->update();
		header('location:' . URL . '/supplier');
	}

	public function delete($id)
	{
		$this->model->delete($id);
		header('location:' . URL . '/supplier');
	}
}

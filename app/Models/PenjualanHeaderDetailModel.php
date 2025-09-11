<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\MasterBarangModel;

class PenjualanHeaderDetailModel extends Model
{
    protected $table            = 'penjualan_header_detail';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'no_transaksi',
        'kode_barang',
        'qty',
        'harga',
        'discount',
        'subtotal'
    ];

    /**
     * Getting transaction details along with item names
     */
    public function getDetailsWithBarang(string $noTransaksi): array
    {
        return $this->select('penjualan_header_detail.*, master_barang.nama_barang')
                    ->join('master_barang', 'master_barang.kode_barang = penjualan_header_detail.kode_barang')
                    ->where('no_transaksi', $noTransaksi)
                    ->findAll();
    }
}
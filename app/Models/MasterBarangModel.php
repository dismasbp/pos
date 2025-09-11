<?php

namespace App\Models;

use CodeIgniter\Model;

class MasterBarangModel extends Model
{
    protected $table            = 'master_barang';
    protected $primaryKey       = 'kode_barang';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['kode_barang', 'nama_barang', 'harga'];

    /**
     * Auto Generate kode_barang Format: 00X
     */
    public function generateKodeBarang(): string
    {
        $builder = $this->db->table($this->table);
        $builder->select('kode_barang');
        $builder->orderBy('kode_barang', 'DESC');
        $builder->limit(1);
        $last = $builder->get()->getRowArray();

        $number = 1;
        if ($last) {
            $lastNumber = (int) $last['kode_barang'];
            $number = $lastNumber + 1;
        }

        return str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Cari barang berdasarkan kode
     */
    public function getBarangByKode(string $kode): ?array
    {
        return $this->where('kode_barang', $kode)->first();
    }
}
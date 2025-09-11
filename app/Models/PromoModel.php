<?php

namespace App\Models;

use CodeIgniter\Model;

class PromoModel extends Model
{
    protected $table            = 'promo';
    protected $primaryKey       = 'kode_promo';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = ['kode_promo', 'nama_promo', 'keterangan'];

    /**
     * Auto Generate kode_promo Format: promo-XXX
     */
    public function generateKodePromo(): string
    {
        $prefix = 'promo-';
        $builder = $this->db->table($this->table);
        $builder->select('kode_promo');
        $builder->like('kode_promo', $prefix, 'after');
        $builder->orderBy('kode_promo', 'DESC');
        $builder->limit(1);
        $last = $builder->get()->getRowArray();

        $number = 1;
        if ($last) {
            $lastNumber = (int) substr($last['kode_promo'], strlen($prefix));
            $number = $lastNumber + 1;
        }

        return $prefix . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Getting Promo Function by kode_promo
     */
    public function getPromoByKode(string $kode): ?array
    {
        return $this->where('kode_promo', $kode)->first();
    }
}
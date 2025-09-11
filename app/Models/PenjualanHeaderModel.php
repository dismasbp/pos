<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\PenjualanHeaderDetailModel;
use App\Models\PromoModel;

class PenjualanHeaderModel extends Model
{
    protected $table            = 'penjualan_header';
    protected $primaryKey       = 'no_transaksi';
    protected $useAutoIncrement = false;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'no_transaksi',
        'tgl_transaksi',
        'customer',
        'kode_promo',
        'total_bayar',
        'ppn',
        'grand_total'
    ];

    /**
     * Auto Generate no_transaksi with format: YYYYMM-XXX
     */
    public function generateNoTransaksi()
    {
        $prefix = date('Ym');
        $builder = $this->db->table($this->table);
        $builder->select('no_transaksi');
        $builder->like('no_transaksi', $prefix . '-', 'after');
        $builder->orderBy('no_transaksi', 'DESC');
        $builder->limit(1);
        $last = $builder->get()->getRowArray();

        $number = 1;
        if ($last) {
            $lastNumber = (int) substr($last['no_transaksi'], -3);
            $number = $lastNumber + 1;
        }

        return $prefix . '-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    /**
     * Getting header data along with all transaction details
     */
    public function getWithDetails(string $noTransaksi): ?array
    {
        $header = $this->find($noTransaksi);
        if (!$header) return null;

        $detailModel = new PenjualanHeaderDetailModel();
        $header['details'] = $detailModel->where('no_transaksi', $noTransaksi)->findAll();

        return $header;
    }

    /**
     * Getting header data along with promo information
     */
    public function getWithPromo(string $noTransaksi): ?array
    {
        $header = $this->find($noTransaksi);
        if (!$header) return null;

        if (!empty($header['kode_promo'])) {
            $promoModel = new PromoModel();
            $header['promo'] = $promoModel->find($header['kode_promo']);
        }

        return $header;
    }
}
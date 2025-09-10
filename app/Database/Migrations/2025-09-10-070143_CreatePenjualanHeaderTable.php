<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePenjualanHeaderTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'no_transaksi' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'tgl_transaksi' => [
                'type' => 'DATE',
            ],
            'customer' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'kode_promo' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'total_bayar' => [
                'type' => 'INT',
            ],
            'ppn' => [
                'type' => 'INT',
            ],
            'grand_total' => [
                'type' => 'INT',
            ],
        ]);

        $this->forge->addKey('no_transaksi', true);
        $this->forge->addForeignKey('kode_promo', 'promo', 'kode_promo', 'SET NULL', 'CASCADE');
        $this->forge->createTable('penjualan_header');
    }

    public function down()
    {
        $this->forge->dropTable('penjualan_header');
    }
}

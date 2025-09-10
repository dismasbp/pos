<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePenjualanHeaderDetailTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'auto_increment' => true,
                'unsigned'       => true,
            ],
            'no_transaksi' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'kode_barang' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
            ],
            'qty' => [
                'type' => 'INT',
            ],
            'harga' => [
                'type' => 'INT',
            ],
            'discount' => [
                'type' => 'INT',
                'default' => 0,
            ],
            'subtotal' => [
                'type' => 'INT',
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('no_transaksi', 'penjualan_header', 'no_transaksi', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('kode_barang', 'master_barang', 'kode_barang', 'CASCADE', 'CASCADE');
        $this->forge->createTable('penjualan_header_detail');
    }

    public function down()
    {
        $this->forge->dropTable('penjualan_header_detail');
    }
}

<?php

namespace App\Controllers;
use App\Models\MasterBarangModel;
use App\Models\PromoModel;
use App\Models\PenjualanHeaderModel;
use App\Models\PenjualanHeaderDetailModel;
use Mike42\Escpos\Printer;
use Mike42\Escpos\EscposImage;
use Mike42\Escpos\PrintConnectors\WindowsPrintConnector;

class Transaksi extends BaseController
{
    public function index()
    {
        // Calling Models
        $MasterBarangModel          = new MasterBarangModel();
        $PromoModel                 = new PromoModel();

        // Populating Data
        $items   = $MasterBarangModel->findAll();
        $promos  = $PromoModel->findAll();

        // Parsing Data to View
        $data                   = $this->data ?? [];
        $data['title']          = 'POS - Transaksi';
        $data['description']    = 'Point of Sales PT Natura Pesona Mandiri';
        $data['keywords']       = 'POS, Point of Sales, Natura Pesona Mandiri, Transaksi';
        $data['author']         = 'Dismas Banar Purnandi';
        $data['url']            = base_url('');
        $data['image']          = base_url('favicon/android-icon-192x192.png');
        $data['items']          = $items;
        $data['promos']         = $promos;

        // Rendering View
        return view('transaksi', $data);
    }

    public function create()
    {
        // Calling Models
        $PromoModel                 = new PromoModel();
        $MasterBarangModel          = new MasterBarangModel();
        $PenjualanHeaderModel       = new PenjualanHeaderModel();
        $PenjualanHeaderDetailModel = new PenjualanHeaderDetailModel();

        // Populating Data
        $input              = $this->request->getPost();
        $date               = date('Y-m-d');
        $itemPrice          = [];
        $data_transaction   = [];

        // Calculate Subtotal Per Item
        foreach ($input['qty'] as $itemID => $itemQty) {
            $dataItem   = $MasterBarangModel->where('kode_barang', '00'.$itemID)->first();
            if ($itemID == 3) {
                $price      = (int)$dataItem['harga'];
                // Calculate discount: every 2 pcs, minus 3000
                $pairCount  = floor($itemQty / 2);
                $discount   = $pairCount * 3000;
                $itemPrice[]  = ($price * (int)$itemQty) - $discount;
            } else {
                $itemPrice[]  = (int)$dataItem['harga'] * (int)$itemQty;
            }
        }

        $value          = array_sum($itemPrice);
        $ppn            = round($value * 0.11);
        $total_value    = $value + $ppn;

        // Insert Penjualan Header
        $trx = [
            'no_transaksi'  => $PenjualanHeaderModel->generateNoTransaksi(),
            'tgl_transaksi' => $date,
            'customer'      => $input['customer'],
            'kode_promo'    => $input['kode_promo'] ?? null,
            'total_bayar'   => $value,
            'ppn'           => $ppn,
            'grand_total'   => $total_value,
        ];
        $PenjualanHeaderModel->insert($trx);

        // Getting Data Transaction from Pejualan Header
        $data_transaction['no_transaksi']   = $trx['no_transaksi'];
        $data_transaction['tgl_transaksi']  = $trx['tgl_transaksi'];
        $data_transaction['customer']       = $trx['customer'];
        $data_transaction['kode_promo']     = $trx['kode_promo'];
        $data_transaction['total_bayar']    = $trx['total_bayar'];
        $data_transaction['ppn']            = $trx['ppn'];
        $data_transaction['grand_total']    = $trx['grand_total'];

        // Data for Penjualan Header Detail
        if (!empty($input['qty'])) {
            foreach ($input['qty'] as $itemID => $itemQty) {
                $dataItem   = $MasterBarangModel->where('kode_barang', '00'.$itemID)->first();
                if ($dataItem) {
                    // Calculate Discount
                    if ($itemID == 3) {
                        // Calculate discount: every 2 pcs, minus 3000
                        $pairCount  = floor($itemQty / 2);
                        $discount   = $pairCount * 3000;
                    } else {
                        $discount   = 0;
                    }

                    // Calculate Subtotal
                    $subtotal = (int)$dataItem['harga'] * (int)$itemQty - (Int)$discount;

                    $PenjualanHeaderDetailModel->insert([
                        'no_transaksi'  => $trx['no_transaksi'],
                        'kode_barang'   => $dataItem['kode_barang'],
                        'qty'           => $itemQty,
                        'harga'         => $dataItem['harga'],
                        'discount'      => $discount,
                        'subtotal'      => $subtotal,
                    ]);

                    // Getting Data Transaction from Pejualan Header Detail
                    $data_transaction['details'][] = [
                        'kode_barang'   => $dataItem['kode_barang'],
                        'nama_barang'   => $dataItem['nama_barang'],
                        'qty'           => $itemQty,
                        'harga'         => $dataItem['harga'],
                        'discount'      => $discount,
                        'subtotal'      => $subtotal,
                    ];
                }
            }
        }

        // Prepare data for print/redirect
        $transactions           = $PenjualanHeaderModel->where('no_transaksi', $trx['no_transaksi'])->first();
        $data                   = $this->data;
        $data['title']          = 'Print Transaksi - '.$trx['no_transaksi'];
        $data['description']    = 'Nota Transaksi '.$trx['no_transaksi'].' PT Natura Pesona Mandiri';
        $data['transactions']   = $data_transaction;

        return view('Views/print', $data);

        // $this->printNota($trx['no_transaksi']);
        // return redirect()->to(base_url(''));
    }

    
    /**
     * Function using ESC/POS to print directly to printer (Windows only) not working
     */

    // public function printNota($noTransaksi)
    // {
    //     $PenjualanHeaderModel       = new PenjualanHeaderModel();
    //     $PenjualanHeaderDetailModel = new PenjualanHeaderDetailModel();

    //     // Ambil data transaksi
    //     $header  = $PenjualanHeaderModel->where('no_transaksi', $noTransaksi)->first();
    //     $details = $PenjualanHeaderDetailModel->where('no_transaksi', $noTransaksi)->findAll();

    //     if (!$header) {
    //         return "Transaksi tidak ditemukan!";
    //     }

    //     try {
    //         $connector = new WindowsPrintConnector("POS-58");

    //         $printer = new Printer($connector);

    //         $printer->setJustification(Printer::JUSTIFY_CENTER);
    //         $printer->setTextSize(1, 2);
    //         $printer->text("PT Natura Pesona Mandiri\n");
    //         $printer->setTextSize(1, 1);
    //         $printer->text("--------------------------------\n");

    //         $printer->setJustification(Printer::JUSTIFY_LEFT);
    //         $printer->text("No: " . $header['no_transaksi'] . "\n");
    //         $printer->text("Tgl: " . date('d-m-Y', strtotime($header['tgl_transaksi'])) . "\n");
    //         $printer->text("Customer: " . $header['customer'] . "\n");
    //         $printer->text("--------------------------------\n");

    //         foreach ($details as $item) {
    //             $line1 = $item['nama_barang'] . "\n";
    //             $line2 = "  " . $item['qty'] . " x " . number_format($item['harga']) .
    //                      "  " . str_pad(number_format($item['subtotal']), 10, " ", STR_PAD_LEFT) . "\n";

    //             $printer->text($line1);
    //             $printer->text($line2);

    //             if ($item['discount'] > 0) {
    //                 $printer->text("  Diskon: -" . number_format($item['discount']) . "\n");
    //             }
    //         }

    //         $printer->text("--------------------------------\n");
    //         $printer->text("Subtotal : " . number_format($header['total_bayar']) . "\n");
    //         $printer->text("PPN (11%): " . number_format($header['ppn']) . "\n");
    //         $printer->text("TOTAL    : " . number_format($header['grand_total']) . "\n");
    //         $printer->text("--------------------------------\n");

    //         $printer->setJustification(Printer::JUSTIFY_CENTER);
    //         $printer->text("Terima Kasih\n");
    //         $printer->text("PT Natura Pesona Mandiri\n");
    //         $printer->feed(3);
    //         $printer->cut();

    //         $printer->close();

    //         return "Nota berhasil dicetak!";

    //     } catch (\Exception $e) {
    //         return "Error printing: " . $e->getMessage();
    //     }
    // }
}

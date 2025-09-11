<?= $this->extend('layout') ?>
<?= $this->section('extraScript') ?>
<style>
    html {
        height: 100%;
    }

    body {
        height: 100%;
        margin: 0;
        padding: 0;
    }

    @media print {
        #btn {
            display: none;
        }
    }
</style>
<?= $this->endSection() ?>
<?= $this->section('main') ?>
<div class="uk-flex uk-flex-center uk-background-secondary">
    <div class="uk-child-width-1-2 uk-flex uk-flex-center" id="btn" uk-grid>
        <div class="uk-text-center uk-margin-top">
            <!-- Button Back -->
            <a class="uk-icon-button" uk-icon="arrow-left" href="<?= base_url('') ?>"></a>
        </div>
        <div class="uk-text-center uk-margin">
            <!-- Button Print -->
            <a class="uk-icon-button" uk-icon="print" onclick="printOut()"></a>
        </div>
    </div>
</div>
<div class="uk-flex uk-flex-center">
    <div class="uk-padding-small" style="width:58mm; background: #fff;">
        <div class="uk-margin-small uk-margin-top uk-width-1-1 uk-text-center">
            <img src="/logo.jpeg" alt="PT. Natura Pesona Mandiri" style="height: 100px;">
        </div>
        
        <!-- No & Date Transaction -->
        <div class="uk-text-xsmall uk-margin-top">
            <div uk-grid>
                <div class="uk-width-1-2">No. Transaksi: <?= $transactions['no_transaksi'] ?></div>
                <div class="uk-width-1-2 uk-text-right"><?= date('l, d M Y', strtotime($transactions['tgl_transaksi'])); ?></div>
            </div>
        </div>

        <hr style ="border-top: 3px double #8c8b8b">

        <!-- Penjualan Header Detail -->
        <?php foreach ($transactions['details'] as $trxdet) { ?>
            <div class="uk-margin-small uk-text-xsmall">
                <div class="uk-text-bold">
                    <?= $trxdet['nama_barang']?>
                </div>
                <div class="uk-grid-collapse" uk-grid>
                    <div class="uk-width-1-2">x<?=$trxdet['qty']?> @<?=$trxdet['harga']?></div>
                    <div class="uk-width-1-2 uk-text-right"><?= (Int)$trxdet['harga'] * (Int)$trxdet['qty'] ?></div>
                </div>
                <div class="uk-grid-collapse" uk-grid>
                    <?php
                    if ($trxdet['discount'] != '0') {
                        echo "<div class='uk-width-1-2'>(".$trxdet['discount'].")</div>";
                        echo "<div class='uk-width-1-2 uk-text-right'>-" .$trxdet['discount']. "</div>";
                    }
                    ?>
                </div>
            </div>
        <?php } ?>

        <hr class="uk-margin-small" style ="border-top: 3px double #8c8b8b">

        <div class="uk-margin-small uk-text-xsmall">
            <div class="uk-grid-collapse" uk-grid>
                <div class="uk-width-1-2 uk-text-bold ">Subtotal</div>
                <div class="uk-width-1-2  uk-text-bold uk-text-right"><?= $transactions['total_bayar'] ?></div>
            </div>
            <div class="uk-grid-collapse" uk-grid>
                <div class='uk-width-1-2 uk-text-bold'>PPN</div>
                <div class='uk-width-1-2  uk-text-bold uk-text-right'><?= $transactions['ppn'] ?></div>
            </div>

            <hr class="uk-margin-small" style ="border-top: 3px double #8c8b8b">

            <div class="uk-grid-collapse" uk-grid>
                <div class="uk-width-1-2 uk-text-bold">Total Pembelian</div>
                <div class="uk-width-1-2  uk-text-bold uk-text-right"><?= $transactions['grand_total'] ?></div>
            </div>
        </div>
        
        <div class="uk-width-1-1 uk-text-bold">
            <div class="uk-text-center fptagline" style="font-size: 10px;">PT Natura Pesona Mandiri</div>
        </div>

        <hr>
    </div>
</div>
<script>
    var lama = 1000;
    t = null;
    function printOut(){
        window.print();
        t = setTimeout("self.close()",lama);
    }
</script>
<?= $this->endSection() ?>
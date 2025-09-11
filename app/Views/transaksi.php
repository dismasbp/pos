<?= $this->extend('layout') ?>
<?= $this->section('extraScript') ?>
<link rel="stylesheet" href="css/code.jquery.com_ui_1.13.2_themes_base_jquery-ui.css">
<script src="js/code.jquery.com_jquery-3.6.0.js"></script>
<script src="js/code.jquery.com_ui_1.13.2_jquery-ui.js"></script>
<script src="js/jquery.validate.min.js"></script>
<?= $this->endSection() ?>
<?= $this->section('main') ?>
<!-- Header Section -->
<header class="uk-navbar-container tm-navbar-container" style="background-color:#000;">
    <div class="uk-container uk-container-expand uk-margin">
        <div class="uk-flex-middle" uk-navbar>

            <!-- Navbar Left -->
            <div class="uk-navbar-left">
                <a class="uk-navbar-toggle" href="#offcanvas" uk-navbar-toggle-icon uk-toggle width="35" height="35" role="button" aria-label="Open menu" style="color: #000;"></a>
            </div>
            <!-- Navbar Left End -->

            <!-- Navbar Center -->
            <div class="uk-navbar-center">
                <a class="uk-navbar-item uk-logo" href="<?=base_url();?>" aria-label="Back To Home">
                    <img src="/logo.jpeg" alt="PT. Natura Pesona Mandiri" style="height: 70px;">
                </a>
            </div>
            <!-- Navbar Center End -->
            
            <!-- Navbar Right -->
            <div class="uk-navbar-right">
                <div class="uk-child-width-auto uk-grid-divider" uk-grid>
                    <div>
                        <a uk-icon="cart" uk-toggle="target: #tambahdata"></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- Header Section end -->

<!-- Left Sidebar Section -->
<div id="offcanvas" uk-offcanvas="mode: push; overlay: true">
    <div class="uk-offcanvas-bar" role="dialog" aria-modal="true">
        <nav>
            <ul class="uk-nav uk-nav-default tm-nav uk-light" uk-nav>
                <li class="tm-main-navbar <?=($uri->getSegment(1)==='')?'uk-active':''?>">
                    <a class="tm-h3" href="<?= base_url('') ?>"><span uk-icon="icon: cart"></span> Transaksi</a>
                </li>
                <li class="tm-main-navbar <?=($uri->getSegment(1)==='trxhistory')?'uk-active':''?>">
                    <a class="tm-h3" href="<?= base_url('trxhistory') ?>"><span uk-icon="icon: history"></span> Riwayat Transaksi</a>
                </li>
                <li class="tm-main-navbar <?=($uri->getSegment(1)==='barang')?'uk-active':''?>">
                    <a class="tm-h3" href="<?= base_url('barang') ?>"><span uk-icon="icon: bookmark"></span> Barang</a>
                </li>
                <li class="tm-main-navbar <?=($uri->getSegment(1)==='promo')?'uk-active':''?>">
                    <a class="tm-h3" href="<?= base_url('promo') ?>"><span uk-icon="tag"></span> Promo</a>
                </li>
            </ul>
        </nav>
    </div>
</div>
<!-- Left Sidebar Section end -->

<!-- Modal Detail Transaction -->
<div uk-modal class="uk-flex-top uk-modal-container" id="tambahdata" >
    <div class="uk-modal-dialog" uk-overflow-auto>
        <div class="uk-modal-content">
            <div class="uk-modal-header">
                <div class="uk-child-width-1-2" uk-grid>
                    <div>
                        <h5 class="uk-modal-title" id="tambahdata" >Detail Pesanan</h5>
                    </div>
                    <div class="uk-text-right">
                        <button class="uk-modal-close uk-icon-button-delete" uk-icon="icon: close;" type="button"></button>
                    </div>
                </div>
            </div>
            <form class="uk-form-stacked" name="order" action="transaksi/create" id="order" role="form" method="post">
                <?= csrf_field() ?>
                
                <div class="uk-modal-body">
                    <div class="uk-margin-bottom">
                        <h4 class="uk-margin-remove">Pelanggan</h4>
                        <div class="uk-margin-small">
                            <div class="uk-width-1-1">
                                <input class="uk-input" id="customer" name="customer" required />
                            </div>
                        </div>
                    </div>

                    <div class="uk-margin" id="promo">
                        <h4 class="uk-h4 uk-margin-remove-bottom">Promo</h4>
                        <?php
                            $countpromo = 1;
                            foreach ($promos as $promo){ ?>
                                <div class="tm-h2"><?= $countpromo++.'. '.$promo['nama_promo'].' '. $promo['keterangan'] ?></div>
                                <input type="hidden" name="kode_promo" value="<?= $promo['kode_promo'] ?>">
                            <?php
                            }
                        ?>
                    </div>

                    <div class="uk-margin">
                        <h4 class="uk-h4 uk-margin-remove-bottom">Pesanan</h4>
                        <div id="products"></div>
                    </div>

                    <div class="uk-margin">
                        <h4 class="uk-h4 uk-margin-remove-bottom">Subtotal</h4>
                        <div class="uk-h4 uk-margin-remove-top" min="0" id="subtotal">0</div>
                    </div>

                    <div class="uk-margin" id="tax">
                        PPN 11%
                    </div>
                </div>

                <div class="uk-modal-footer" style="border-top: 0;">
                    <div class="uk-margin">
                        <div class="uk-width-1-1 uk-text-center">
                            <div class="uk-flex-top tm-h3">Total</div>
                        </div>
                        <div class="uk-width-1-1 uk-text-center">
                            <div class="tm-h2 uk-text-bold" id="finalprice" value="0">Rp</div>
                        </div>
                    </div>
                    <div class="uk-margin uk-flex uk-flex-center">
                        <button type="submit" id="pay" class="uk-button uk-button-primary uk-button-large uk-text-center" style="border-radius: 8px; width: 260px;" disabled>Bayar</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- Modal Detail Transaction End -->

<!-- Main Section -->
<main role="main">
    <div class="tm-main">
        <?php
        if ($ismobile === true) {
            $mainContainer = '';
            $mainCard = '';
        } else {
            $mainContainer = 'uk-container uk-container-expand uk-padding-remove-horizontal';
            $mainCard = 'tm-main-card ';
        }
        ?>
        <div class="<?=$mainContainer?>">
            <div class="<?=$mainCard?>uk-panel uk-panel-trx-scrollable" style="background-color: #363636;">
                <?= view('Views/errors/_message_block') ?>
                <!-- Item List -->
                <div class="uk-child-width-1-3 uk-child-width-1-5@l" uk-grid uk-height-match="target: > div > .uk-card > .uk-card-body">
                    <?php foreach ($items as $item) { ?>
                    <div id="CreateOrder<?= $item['kode_barang'] ?>">
                        <div class="uk-card uk-card-hover uk-card-default" onclick="CreateNewOrder(<?= $item['kode_barang'] ?>, '<?= htmlspecialchars($item['nama_barang'], ENT_QUOTES) ?>', <?= $item['harga'] ?>)">
                            <div class="uk-card-body uk-flex uk-flex-center uk-flex-middle">
                                <div class="tm-h4 uk-text-center uk-text-bolder"><?= $item['nama_barang'] ?></div>
                            </div>
                        </div>
                    </div>
                    <?php } ?>
                </div>
                <!-- End Item List -->
            </div>
        </div>
    </div>
</main>
<!-- Main Section end -->

<script>
    // Input Item to Cart Function
    function CreateNewOrder(id, nama_barang, harga) {
        // Defining Variable Counter
        var count = 1;

        // Validation if Item Already Exist
        if ($("#product" + id).length) {
            alert('Barang Telah Dimasukkan, Silahkan Ubah Jumlah Barang pada Keranjang!');
        } else {
            let minstock = 1;
            let minval = count;

            const products = document.getElementById('products');

            const productgrid = document.createElement('div');
            productgrid.setAttribute('id', 'product' + id);
            productgrid.setAttribute('class', 'uk-margin-small uk-flex-middle cart-item');
            productgrid.setAttribute('uk-grid', '');

            const addcontainer = document.createElement('div');
            addcontainer.setAttribute('class', 'uk-width-1-6');

            const productqtyinputadd = document.createElement('div');
            productqtyinputadd.setAttribute('id', 'addqty' + id);
            productqtyinputadd.setAttribute('class', 'tm-h2 pointerbutton uk-button uk-button-small uk-button-primary');
            productqtyinputadd.setAttribute('onclick', 'handleCount(' + id + ', 1)');
            productqtyinputadd.innerHTML = '+';

            const delcontainer = document.createElement('div');
            delcontainer.setAttribute('class', 'uk-width-1-6');

            const productqtyinputdel = document.createElement('div');
            productqtyinputdel.setAttribute('id', 'delqty' + id);
            productqtyinputdel.setAttribute('class', 'tm-h2 pointerbutton uk-button uk-button-small uk-button-danger');
            productqtyinputdel.setAttribute('onclick', 'handleCount(' + id + ', 0)');
            productqtyinputdel.innerHTML = '-';

            const quantitycontainer = document.createElement('div');
            quantitycontainer.setAttribute('class', 'tm-h2 uk-width-1-6@m uk-width-1-3');

            const productqty = document.createElement('div');

            const inputqty = document.createElement('input');
            inputqty.setAttribute('type', 'number');
            inputqty.setAttribute('id', "qty[" + id + "]");
            inputqty.setAttribute('name', "qty[" + id + "]");
            inputqty.setAttribute('class', 'uk-input uk-form-width-small');
            inputqty.setAttribute('min', minstock);
            inputqty.setAttribute('value', '1');

            const namecontainer = document.createElement('div');
            namecontainer.setAttribute('class', 'uk-width-1-3@m uk-width-1-2');

            const productname = document.createElement('div');
            productname.setAttribute('id', 'name' + id);
            productname.setAttribute('class', 'tm-h5');
            productname.innerHTML = nama_barang;

            const pricecontainer = document.createElement('div');
            pricecontainer.setAttribute('class', 'uk-width-1-6@m uk-width-1-2');

            const productprice = document.createElement('div');
            productprice.setAttribute('id', 'price' + id);
            productprice.setAttribute('class', 'tm-h5');
            productprice.setAttribute('name', 'price[]');

            function showprice() {
                var qty                 = inputqty.value;
                var sellPrice           = harga;
                var price               = qty * sellPrice;
                productprice.innerHTML  = price;
                return price;
            }

            productprice.setAttribute('value', showprice());
            productprice.innerHTML = showprice();

            inputqty.onchange = function () { showprice(); updateSubtotal(); totalcount(); };

            var sellprice = document.createElement('input');
            sellprice.setAttribute('id', 'sellprice' + id);
            sellprice.setAttribute('hidden', '');
            sellprice.value = harga;

            addcontainer.appendChild(productqtyinputadd);
            productqty.appendChild(inputqty);
            quantitycontainer.appendChild(productqty);
            delcontainer.appendChild(productqtyinputdel);
            pricecontainer.appendChild(productprice);
            namecontainer.appendChild(productname);
            productgrid.appendChild(delcontainer);
            productgrid.appendChild(quantitycontainer);
            productgrid.appendChild(addcontainer);
            productgrid.appendChild(namecontainer);
            productgrid.appendChild(pricecontainer);
            products.appendChild(sellprice);
            products.appendChild(productgrid);

            updateSubtotal();
            totalcount();
        }
    }

    function handleCount(id, type) {
        var inputqty        = document.getElementById('qty[' + id + ']');
        var sellprice       = document.getElementById('sellprice' + id);
        var productprice    = document.getElementById('price' + id);
        var productgrid     = document.getElementById('product' + id);
        var count           = parseInt(inputqty.value);

        if (type === 1) {
            count++;
            inputqty.value = count;
        } else if (type === 0) {
            count--;
            if (count <= 0) {
                inputqty.value = '0';
                inputqty.remove();
                productgrid.remove();
                updateSubtotal();
                totalcount();
                return;
            } else {
                inputqty.value = count;
            }
        }

        var harga = parseFloat(sellprice.value) || 0;
        var total = harga * count;

        // Special price logic for id 003 or Facial Care
        if (id == 3 || id == '003' || id == '3') {
            // Every 2 pcs, minus 3000 from total price
            var discountTimes       = Math.floor(count / 2);
            var discount            = discountTimes * 3000;
            total                   = (harga * count) - discount;
            if (total < 0) total    = 0;
        }

        productprice.innerHTML  = total;
        productprice.value      = total;

        updateSubtotal();
        totalcount();
    }

    // Update subtotal when cart changes
    function updateSubtotal() {
        var prices      = document.querySelectorAll("div[name='price[]']");
        var subtotal    = 0;
        prices.forEach(function(priceDiv) {
            subtotal += Number(priceDiv.innerText) || 0;
        });
        document.getElementById('subtotal').innerHTML = subtotal;
    }

    // Payment validation and calculation
    function totalcount() {
        // Subtotal
        var subtotal    = Number(document.getElementById('subtotal').innerText) || 0;
        // Tax
        var tax         = Math.round(subtotal * 0.11);
        // Final Price
        var totalprice   = subtotal + tax;
        // Printing The Final Price
        var printprice  = totalprice >= 0 ? totalprice : "Maaf, Total Harga Tidak Bisa Minus!";
        var finalprice  = document.getElementById('finalprice');
        finalprice.innerHTML = 'Rp. ' + printprice + ',-';
        // Enable/disable pay button
        var buttonpay = document.getElementById('pay');
        if (typeof totalprice === "number" && totalprice >= 0) {
            buttonpay.removeAttribute('disabled');
        } else {
            buttonpay.setAttribute('disabled', '');
        }
    }

    // Observe changes in products div to update subtotal and total
    const productsElem = document.getElementById('products');
    const subtotalElem = document.getElementById('subtotal');
    const observer = new MutationObserver(function() {
        updateSubtotal();
        totalcount();
    });
    observer.observe(productsElem, { childList: true, subtree: true });

    // Also update subtotal and total when any qty input changes
    productsElem.addEventListener('change', function(e) {
        if (e.target && e.target.type === 'number') {
            updateSubtotal();
            totalcount();
        }
    });

    // Attach listeners for value changes
    if (document.getElementById('value')) {
        document.getElementById('value').addEventListener('change', totalcount);
    }

    // Update total on subtotal change
    const subtotalObserver = new MutationObserver(totalcount);
    subtotalObserver.observe(document.getElementById('subtotal'), { childList: true });

    // Initial subtotal and total calculation
    updateSubtotal();
    totalcount();
</script>
<?= $this->endSection() ?>
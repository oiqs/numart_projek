<!-- SECTION -->
        <div class="section">
            <?php 
                if ($this->session->flashdata('pesan')) {
                   echo '<div class="alert alert-success alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
                  <h5><i class="icon fa fa-check"></i>';
                   echo $this->session->flashdata('pesan');
                   echo '</h5></div>';

                 } ?>
            <!-- container -->
            <div class="container">
                <?php echo form_open('belanja/update'); ?>
                <!-- row -->
                <div class="row">
                    <table class="table" cellpadding="6" cellspacing="1" style="width:100%">

            <tr>
                    <th>QTY</th>
                    <th class="text-center">Nama Barang</th>
                    <th class="text-center">Harga</th>
                    <th class="text-center">Berat</th>
                    <th class="text-center">Sub-Total</th>
                    <th class="text-center">Action</th>
            </tr>

            <?php $i = 1; ?>

            <?php
             $tot_berat = 0;
             foreach ($this->cart->contents() as $items) { 
             $barang = $this->m_home->detail_barang($items['id']);
             $berat = $items['qty'] * $barang->berat;
             $tot_berat = $tot_berat + $berat;
            ?>
                    <tr>
                         <td>
                            <?php 
                            echo form_input(array('name' => $i.'[qty]',
                             'value' => $items['qty'], 
                             'maxlength' => '3',
                             'min' => '0',
                             'size' => '5',
                             'type' => 'number',
                             'class' => 'from-control'
                             )); 
                             ?>
                        </td>
                            <td class="text-center"><?php echo $items['name']; ?></td>
                            <td class="text-center">Rp. <?php echo number_format($items['price'], 0); ?></td>
                            <td class="text-center"><?= $tot_berat ?> Gr</td>
                            <td class="text-center">Rp. <?php echo number_format($items['subtotal'], 0); ?></td>
                            <td class="text-center">
                                <a href="<?= base_url('belanja/delete/' . $items['rowid']) ?>" class="btn btn-danger btn-sm"><i class="fa fa-trash"></i></a>
                            </td>
                    </tr>

            <?php $i++; ?>

            <?php } ?>

            <tr>
                    <td class="right">
                        <h3>Total :</h3>
                    </td>
                    <td class="right">
                        <h3>Rp.<?php echo number_format($this->cart->total(), 0); ?></h3>
                    </td>
                    <th>Total Berat : <?= $tot_berat ?> Gr</th>
                    <td></td>
                    <td></td>
                    <td></td>
            </tr>

            </table>

            <button type="submit" class="btn btn-primary btn-flat"><i class="fa fa-save"></i> Update Cart</button>
             <a href="<?= base_url('belanja/clear')?>" class="btn btn-danger btn-flat"><i class="fa fa-recycle"></i> Clear Cart</a>
              <a href="<?= base_url('belanja/checkout') ?>" class="btn btn-success btn-flat"><i class="fa fa-check-square"></i> Check Out</a>     
            <?php echo form_close(); ?>
                </div>
                <!-- /row -->
            </div>
            <!-- /container -->
        </div>
        <!-- /SECTION -->

        
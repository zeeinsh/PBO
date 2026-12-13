<?php

require_once ('./Jasa.php');
require_once ('./va.php');
require_once ('./qris.php');

use Pbo\Marketplace\Jasa;
use Pbo\Marketplace\VirtualAccount;
use Pbo\Marketplace\Qris;

$produk = new Jasa();
$produk->setKode('P0001')
       ->setNama('Laptop')
       ->setHarga(10000000)
       ->setStok(5);

echo "Produk: " . $produk->getNama() . "<br/>";
echo "Harga: " . $produk->getHarga() . "<br/>";
echo "Stok: " . $produk->getStok() . "<br/>";
echo "Pajak: " . $produk->persenPajak() . "%<br/>";
echo "Total harga setelah pajak: Rp" . $produk->hitungTotal() . "<br/>";
echo "Metode Pembayaran: " . $produk->payment(new VirtualAccount()) . "<br/>";
echo "Metode Pembayaran: " . $produk->payment(new Qris());

?>
<?php

namespace Pbo\Marketplace;

trait Produk
{
    private string $kode;
    private string $nama;
    private int $harga;
    private int $stok;

    public const PAJAK = 0.11;

    public function __construct(
        string $kode = '',
        string $nama = '',
        int $harga = 0,
        int $stok = 0
    ) {
        $this->kode = $kode;
        $this->nama = $nama;
        $this->harga = $harga;
        $this->stok = $stok;
    }

    # setter
    public function setKode(string $kode): self
    {
        $this->kode = $kode;
        return $this;
    }

    public function setNama(string $nama): self
    {
        $this->nama = $nama;
        return $this;
    }

    public function setHarga(int $harga): self
    {
        if ($harga <= 0) {
            echo "Harga tidak boleh 0 atau kurang";
            return $this;
        }
        $this->harga = $harga;
        return $this;
    }

    public function setStok(int $stok): self
    {
        if ($stok <= 0) {
            echo "Stok tidak boleh 0 atau kurang";
            return $this;
        }
        $this->stok = $stok;
        return $this;
    }

    # getter
    public function getKode(): string
    {
        return $this->kode;
    }

    public function getNama(): string
    {
        return $this->nama;
    }

    public function getHarga(): int
    {
        return $this->harga;
    }

    public function getStok(): int
    {
        return $this->stok;
    }

    // method
    public static function persenPajak(): float
    {
        return self::PAJAK * 100;
    }

    public function hitungPajak(): float
    {
        return $this->harga * self::PAJAK;
    }

    public function hitungTotal(): float
    {
        return $this->harga + $this->hitungPajak();
    }

    public function tampil(): void
    {
        echo "Produk: " . $this->nama . "<br/>";
        echo "Harga: Rp. " . $this->harga . "<br/>";
        echo "Stok: " . $this->stok . "<br/>";
        echo "Pajak: " . self::persenPajak() . "%<br/>";
        echo "Total harga setelah pajak: Rp. " . $this->hitungTotal() . "<br/>";
    }
}
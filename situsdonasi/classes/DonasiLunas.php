<?php
class DonasiLunas extends Donasi
{
    public function status(): string { return 'lunas'; }

    public function tampilkanInfo(): string
    {
        return $this->getNama() . ', donasi Anda sudah lunas.';
    }
}

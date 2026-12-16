<?php

interface PeminjamanInterface
{
    public function ajukanPeminjaman(): string;

    public function setujuiPeminjaman(): string;

    public function tolakPeminjaman(): string;
}

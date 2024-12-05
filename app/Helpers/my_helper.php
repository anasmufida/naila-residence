<?php
use CodeIgniter\HTTP\IncomingRequest;

function format_rupiah($angka){
    $rupiah=number_format($angka,0,'.','.');
    return $rupiah;
  }
  

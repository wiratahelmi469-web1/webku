<?php
class Produk{
    //member1 var
    private $koneksi;
    //member2 konstruktor
    public function __construct(){
        global $dbh; //instance obj dbkoneksi.php
        $this->koneksi = $dbh;
    }
    //member3 fungsionalitas CRUD
    public function index()
    {
        $sql = "SELECT produk.*, jenis.nama AS kategori
                FROM produk
                INNER JOIN jenis ON jenis.id = produk.idjenis
                ORDER BY produk.id DESC";
        $rs = $this->koneksi->query($sql);
        return $rs;
    }

    public function getProduk($id){
        $sql ="SELECT produk.*, jenis.nama AS kategori
            FROM produk INNER JOIN jenis 
            ON jenis.id = produk.idjenis WHERE produk.id = ?";
            //PDO prepare statement
            $ps = $this->koneksi->prepare($sql);
            $ps->execute([$id]);
            $rs = $ps->fetch();
            return $rs;
    }

    
    // fungsi untuk simpen data produk (create)
    public function simpan($data)
    {
        $sql = "INSERT INTO produk (kode, nama, kondisi, harga, stok, idjenis, foto) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $ps = $this->koneksi->prepare($sql);
        $ps->execute($data);
    }

    
}
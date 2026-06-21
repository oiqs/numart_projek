<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rajaongkir extends CI_Controller 
{
	private $api_key = 'eacb496a0c1a7159ca0e811840ffb8e8';

	public function __construct()
	{
		parent:: __construct();
		$this->load->model('m_admin');
	}

	 public function provinsi()
    {
        $curl = curl_init();

        curl_setopt_array($curl,[
            CURLOPT_URL => "https://rajaongkir.komerce.id/api/v1/destination/province",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "key: ".$this->api_key
            ]
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        $result = json_decode($response,true);

        echo "<option value=''>-- Pilih Provinsi --</option>";

        if(isset($result['data'])){
            foreach($result['data'] as $row){
                echo "<option value='".$row['name']."' data-id='".$row['id']."'>";
                echo $row['name'];
                echo "</option>";
            }
        }
    }

    public function kota()
    {
        $id_provinsi = $this->input->post('id_provinsi');

        $curl = curl_init();

        curl_setopt_array($curl,[
            CURLOPT_URL => "https://rajaongkir.komerce.id/api/v1/destination/city/".$id_provinsi,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "key: ".$this->api_key
            ]
        ]);

        $response = curl_exec($curl);
        curl_close($curl);

        $result = json_decode($response,true);

        echo "<option value=''>-- Pilih Kota --</option>";

        if(isset($result['data'])){
            foreach($result['data'] as $row){
                echo "<option value='".$row['name']."' data-id='".$row['id']."'>";
                echo $row['name'];
                echo "</option>";
            }
        }
    }

    public function expedisi()
    {
        echo '<option value="">-- Pilih Expedisi --</option>';
        echo '<option value="jne">JNE</option>';
        echo '<option value="tiki">TIKI</option>';
        echo '<option value="pos">POS Indonesia</option>';
        echo '<option value="jnt">J&T</option>';
    }

    public function paket()
{
    $setting = $this->m_admin->data_setting();
    $origin = $setting->lokasi;

    $destination = $this->input->post('id_kota');
    $courier = strtolower($this->input->post('expedisi'));
    $weight = $this->input->post('berat');

    if (empty($destination) || empty($courier) || empty($weight)) {
        echo "<option value=''>-- Pilih Paket --</option>";
        return;
    }

    $curl = curl_init();

    curl_setopt_array($curl, [
        CURLOPT_URL => "https://rajaongkir.komerce.id/api/v1/calculate/domestic-cost",
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query([
            "origin" => $origin,
            "destination" => $destination,
            "weight" => $weight,
            "courier" => $courier
        ]),
        CURLOPT_HTTPHEADER => [
            "key: ".$this->api_key
        ]
    ]);

    $response = curl_exec($curl);
    curl_close($curl);

    $result = json_decode($response, true);

    echo "<option value=''>-- Pilih Paket --</option>";

    if (!empty($result['data'])) {

        foreach ($result['data'] as $row) {

            $tarif = $row['cost'];
            $etd = $row['etd'] ?? '-';

            echo "<option 
                value='".$row['service']."'
                ongkir='".$tarif."'
                estimasi='".$etd."'>";

            echo strtoupper($row['service']) .
                 " | Rp " .
                 number_format($tarif,0,',','.') .
                 " | " .
                 $etd;

            echo "</option>";
        }

    } else {
        echo "<option value=''>paket kosong</option>";
    }
}
    
}
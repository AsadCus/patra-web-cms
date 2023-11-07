<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProvincesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {


        \DB::table('provinces')->delete();

        \DB::table('provinces')->insert(array (
            0 =>
            array (
                'id' => 1,
                'prov_id' => 11,
                'prov_name' => 'ACEH',
                'osm_name' => 'Aceh',
                'simple_name' => 'Aceh',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            1 =>
            array (
                'id' => 2,
                'prov_id' => 12,
                'prov_name' => 'SUMATERA UTARA',
                'osm_name' => 'Sumatera Utara',
                'simple_name' => 'SumUt',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            2 =>
            array (
                'id' => 3,
                'prov_id' => 13,
                'prov_name' => 'SUMATERA BARAT',
                'osm_name' => 'Sumatera Barat',
                'simple_name' => 'SumBar',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            3 =>
            array (
                'id' => 4,
                'prov_id' => 14,
                'prov_name' => 'RIAU',
                'osm_name' => 'Riau',
                'simple_name' => 'Riau',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            4 =>
            array (
                'id' => 5,
                'prov_id' => 15,
                'prov_name' => 'JAMBI',
                'osm_name' => 'Jambi',
                'simple_name' => 'Jambi',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            5 =>
            array (
                'id' => 6,
                'prov_id' => 16,
                'prov_name' => 'SUMATERA SELATAN',
                'osm_name' => 'Sumatera Selatan',
                'simple_name' => 'SumSel',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            6 =>
            array (
                'id' => 7,
                'prov_id' => 17,
                'prov_name' => 'BENGKULU',
                'osm_name' => 'Bengkulu',
                'simple_name' => 'Bengkulu',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            7 =>
            array (
                'id' => 8,
                'prov_id' => 18,
                'prov_name' => 'LAMPUNG',
                'osm_name' => 'Lampung',
                'simple_name' => 'Lampung',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            8 =>
            array (
                'id' => 9,
                'prov_id' => 19,
                'prov_name' => 'KEPULAUAN BANGKA BELITUNG',
                'osm_name' => 'Kepulauan Bangka Belitung',
                'simple_name' => 'KepBaBel',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            9 =>
            array (
                'id' => 10,
                'prov_id' => 21,
                'prov_name' => 'KEPULAUAN RIAU',
                'osm_name' => 'Kepulauan Riau',
                'simple_name' => 'KepRiau',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            10 =>
            array (
                'id' => 11,
                'prov_id' => 31,
                'prov_name' => 'DKI JAKARTA',
                'osm_name' => 'Daerah Khusus Ibukota Jakarta',
                'simple_name' => 'DKIJ',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            11 =>
            array (
                'id' => 12,
                'prov_id' => 32,
                'prov_name' => 'JAWA BARAT',
                'osm_name' => 'Jawa Barat',
                'simple_name' => 'JaBar',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            12 =>
            array (
                'id' => 13,
                'prov_id' => 33,
                'prov_name' => 'JAWA TENGAH',
                'osm_name' => 'Jawa Tengah',
                'simple_name' => 'JaTeng',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            13 =>
            array (
                'id' => 14,
                'prov_id' => 34,
                'prov_name' => 'DAERAH ISTIMEWA YOGYAKARTA',
                'osm_name' => 'Daerah Istimewa Yogyakarta',
                'simple_name' => 'DIY',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            14 =>
            array (
                'id' => 15,
                'prov_id' => 35,
                'prov_name' => 'JAWA TIMUR',
                'osm_name' => 'Jawa Timur',
                'simple_name' => 'JaTim',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            15 =>
            array (
                'id' => 16,
                'prov_id' => 36,
                'prov_name' => 'BANTEN',
                'osm_name' => 'Banten',
                'simple_name' => 'Banten',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            16 =>
            array (
                'id' => 17,
                'prov_id' => 51,
                'prov_name' => 'BALI',
                'osm_name' => 'Bali',
                'simple_name' => 'Bali',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            17 =>
            array (
                'id' => 18,
                'prov_id' => 52,
                'prov_name' => 'NUSA TENGGARA BARAT',
                'osm_name' => 'Nusa Tenggara Barat',
                'simple_name' => 'NTB',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            18 =>
            array (
                'id' => 19,
                'prov_id' => 53,
                'prov_name' => 'NUSA TENGGARA TIMUR',
                'osm_name' => 'Nusa Tenggara Timur',
                'simple_name' => 'NTT',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            19 =>
            array (
                'id' => 20,
                'prov_id' => 61,
                'prov_name' => 'KALIMANTAN BARAT',
                'osm_name' => 'Kalimantan Barat',
                'simple_name' => 'KalBar',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            20 =>
            array (
                'id' => 21,
                'prov_id' => 62,
                'prov_name' => 'KALIMANTAN TENGAH',
                'osm_name' => 'Kalimantan Tengah',
                'simple_name' => 'KalTeng',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            21 =>
            array (
                'id' => 22,
                'prov_id' => 63,
                'prov_name' => 'KALIMANTAN SELATAN',
                'osm_name' => 'Kalimantan Selatan',
                'simple_name' => 'KalSel',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            22 =>
            array (
                'id' => 23,
                'prov_id' => 64,
                'prov_name' => 'KALIMANTAN TIMUR',
                'osm_name' => 'Kalimantan Timur',
                'simple_name' => 'KalTim',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            23 =>
            array (
                'id' => 24,
                'prov_id' => 65,
                'prov_name' => 'KALIMANTAN UTARA',
                'osm_name' => 'Kalimantan Utara',
                'simple_name' => 'KalUt',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            24 =>
            array (
                'id' => 25,
                'prov_id' => 71,
                'prov_name' => 'SULAWESI UTARA',
                'osm_name' => 'Sulawesi Utara',
                'simple_name' => 'SulUt',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            25 =>
            array (
                'id' => 26,
                'prov_id' => 72,
                'prov_name' => 'SULAWESI TENGAH',
                'osm_name' => 'Sulawesi Tengah',
                'simple_name' => 'SulTeng',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            26 =>
            array (
                'id' => 27,
                'prov_id' => 73,
                'prov_name' => 'SULAWESI SELATAN',
                'osm_name' => 'Sulawesi Selatan',
                'simple_name' => 'SulSel',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            27 =>
            array (
                'id' => 28,
                'prov_id' => 74,
                'prov_name' => 'SULAWESI TENGGARA',
                'osm_name' => 'Sulawesi Tenggara',
                'simple_name' => 'SulTenggara',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            28 =>
            array (
                'id' => 29,
                'prov_id' => 75,
                'prov_name' => 'GORONTALO',
                'osm_name' => 'Gorontalo',
                'simple_name' => 'Gorontalo',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            29 =>
            array (
                'id' => 30,
                'prov_id' => 76,
                'prov_name' => 'SULAWESI BARAT',
                'osm_name' => 'Sulawesi Barat',
                'simple_name' => 'SulBar',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            30 =>
            array (
                'id' => 31,
                'prov_id' => 81,
                'prov_name' => 'MALUKU',
                'osm_name' => 'Maluku',
                'simple_name' => 'Maluku',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            31 =>
            array (
                'id' => 32,
                'prov_id' => 82,
                'prov_name' => 'MALUKU UTARA',
                'osm_name' => 'Maluku Utara',
                'simple_name' => 'MalUt',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            32 =>
            array (
                'id' => 33,
                'prov_id' => 91,
                'prov_name' => 'PAPUA',
                'osm_name' => 'Papua',
                'simple_name' => 'Papua',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            33 =>
            array (
                'id' => 34,
                'prov_id' => 92,
                'prov_name' => 'PAPUA BARAT',
                'osm_name' => 'Papua Barat',
                'simple_name' => 'PaBar',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            34 =>
            array (
                'id' => 35,
                'prov_id' => 93,
                'prov_name' => 'PAPUA SELATAN',
                'osm_name' => 'Papua Selatan',
                'simple_name' => 'PaSel',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            35 =>
            array (
                'id' => 36,
                'prov_id' => 94,
                'prov_name' => 'PAPUA TENGAH',
                'osm_name' => 'Papua Tengah',
                'simple_name' => 'PaTeng',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
            36 =>
            array (
                'id' => 37,
                'prov_id' => 95,
                'prov_name' => 'PAPUA PEGUNUNGAN',
                'osm_name' => 'Papua Pegunungan',
                'simple_name' => 'PaPegunungan',
                'locationid' => 1,
                'status' => 1,
                'created_at' => NULL,
                'updated_at' => NULL,
            ),
        ));


    }
}

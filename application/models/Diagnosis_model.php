<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Diagnosis_model extends CI_Model { // <mcsymbol name="Diagnosis_model" filename="Diagnosis_model.php" path="c:\Users\bangt\Downloads\xampp-windows-x64-8.1.25-0-VS16\xampp\htdocs\mypadi\application\models\Diagnosis_model.php" startline="1" type="class"></mcsymbol>
    public function get_gejala() { // <mcsymbol name="get_gejala" filename="Diagnosis_model.php" path="c:\Users\bangt\Downloads\xampp-windows-x64-8.1.25-0-VS16\xampp\htdocs\mypadi\application\models\Diagnosis_model.php" startline="5" type="function"></mcsymbol>
        return $this->db->order_by('kode_gejala', 'ASC')->get('gejala')->result();
    }

    public function get_penyakit_with_rules() { // <mcsymbol name="get_penyakit_with_rules" filename="Diagnosis_model.php" path="c:\Users\bangt\Downloads\xampp-windows-x64-8.1.25-0-VS16\xampp\htdocs\mypadi\application\models\Diagnosis_model.php" startline="10" type="function"></mcsymbol>
        $penyakit = $this->db->order_by('nama_penyakit', 'ASC')->get('penyakit')->result_array();
        $rules = $this->db->select('aturan.id_penyakit, aturan.id_gejala, aturan.bobot')
                          ->from('aturan')
                          ->get()->result_array();

        $byPenyakit = array();
        foreach ($penyakit as $p) {
            $byPenyakit[$p['id_penyakit']] = array(
                'id_penyakit' => $p['id_penyakit'],
                'nama_penyakit' => $p['nama_penyakit'],
                'rules' => array()
            );
        }
        foreach ($rules as $r) {
            if (isset($byPenyakit[$r['id_penyakit']])) {
                $byPenyakit[$r['id_penyakit']]['rules'][] = array(
                    'id_gejala' => $r['id_gejala'],
                    'bobot' => (float)$r['bobot']
                );
            }
        }
        return array_values($byPenyakit);
    }

    public function get_penyakit_by_id($id) { // <mcsymbol name="get_penyakit_by_id" filename="Diagnosis_model.php" path="c:\Users\bangt\Downloads\xampp-windows-x64-8.1.25-0-VS16\xampp\htdocs\mypadi\application\models\Diagnosis_model.php" startline="33" type="function"></mcsymbol>
        return $this->db->where('id_penyakit', (int)$id)->get('penyakit')->row_array();
    }

    public function insert_diagnosa($data) { // <mcsymbol name="insert_diagnosa" filename="Diagnosis_model.php" path="c:\Users\bangt\Downloads\xampp-windows-x64-8.1.25-0-VS16\xampp\htdocs\mypadi\application\models\Diagnosis_model.php" startline="37" type="function"></mcsymbol>
        $this->db->insert('diagnosa', $data);
        return $this->db->insert_id();
    }

    public function insert_detail_diagnosa($batch) { // <mcsymbol name="insert_detail_diagnosa" filename="Diagnosis_model.php" path="c:\Users\bangt\Downloads\xampp-windows-x64-8.1.25-0-VS16\xampp\htdocs\mypadi\application\models\Diagnosis_model.php" startline="42" type="function"></mcsymbol>
        return $this->db->insert_batch('detail_diagnosa', $batch);
    }
}
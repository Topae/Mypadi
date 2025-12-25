<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Diagnosis extends CI_Controller { // <mcsymbol name="Diagnosis" filename="Diagnosis.php" path="c:\Users\bangt\Downloads\xampp-windows-x64-8.1.25-0-VS16\xampp\htdocs\mypadi\application\controllers\Diagnosis.php" startline="1" type="class"></mcsymbol>
    public function __construct() {
        parent::__construct();
        $this->load->model('Diagnosis_model');
        $this->load->helper(array('url','form'));
    }

    public function index() { // <mcsymbol name="index" filename="Diagnosis.php" path="c:\Users\bangt\Downloads\xampp-windows-x64-8.1.25-0-VS16\xampp\htdocs\mypadi\application\controllers\Diagnosis.php" startline="10" type="function"></mcsymbol>
        $data['gejala'] = $this->Diagnosis_model->get_gejala();
        $this->load->view('diagnosis/form', $data);
    }

    public function process() { // <mcsymbol name="process" filename="Diagnosis.php" path="c:\Users\bangt\Downloads\xampp-windows-x64-8.1.25-0-VS16\xampp\htdocs\mypadi\application\controllers\Diagnosis.php" startline="20" type="function"></mcsymbol>
        $nama_petani = $this->input->post('nama_petani', true);
        $nilai_gejala = $this->input->post('gejala', true); // [id_gejala => nilai_user 0..1]
        if (!$nilai_gejala) { $nilai_gejala = array(); }

        // Ambil penyakit beserta aturan/rule
        $penyakit_rules = $this->Diagnosis_model->get_penyakit_with_rules();

        // Skoring sederhana: sum(bobot * nilai_user) / sum(bobot)
        $best = null;
        foreach ($penyakit_rules as $p) {
            $score = 0.0;
            $total_bobot = 0.0;
            foreach ($p['rules'] as $rule) {
                $gid = (int)$rule['id_gejala'];
                $bobot = (float)$rule['bobot'];
                $total_bobot += $bobot;
                $nilai_user = isset($nilai_gejala[$gid]) ? (float)$nilai_gejala[$gid] : 0.0;
                $score += $bobot * $nilai_user;
            }
            $confidence = $total_bobot > 0 ? round(($score / $total_bobot) * 100, 2) : 0.0;

            if ($best === null || $confidence > $best['nilai_keyakinan']) {
                $best = array(
                    'id_penyakit' => $p['id_penyakit'],
                    'nama_penyakit' => $p['nama_penyakit'],
                    'nilai_keyakinan' => $confidence
                );
            }
        }

        $detail_penyakit = $best ? $this->Diagnosis_model->get_penyakit_by_id($best['id_penyakit']) : null;

        // Simpan ke tabel diagnosa
        if (!$this->db->table_exists('diagnosa') || !$this->db->table_exists('detail_diagnosa')) {
            show_error('Required tables not found: diagnosa and/or detail_diagnosa. Please create the tables first.', 500);
            return;
        }
        $diagnosa_id = $this->Diagnosis_model->insert_diagnosa(array(
            'nama_petani' => $nama_petani ? $nama_petani : 'Anonim',
            'tanggal_diagnosa' => date('Y-m-d'),
            'hasil_penyakit' => $best ? $best['nama_penyakit'] : null,
            'nilai_keyakinan' => $best ? $best['nilai_keyakinan'] : null,
        ));

        // Simpan detail gejala yang diinput user
        if ($diagnosa_id && is_array($nilai_gejala)) {
            $details = array();
            foreach ($nilai_gejala as $gid => $nilai) {
                $details[] = array(
                    'id_diagnosa' => $diagnosa_id,
                    'id_gejala' => (int)$gid,
                    'nilai_user' => (float)$nilai
                );
            }
            if (!empty($details)) {
                $this->Diagnosis_model->insert_detail_diagnosa($details);
            }
        }

        $data = array(
            'best' => $best,
            'detail_penyakit' => $detail_penyakit,
            'nilai_gejala' => $nilai_gejala,
            'diagnosa_id' => $diagnosa_id
        );
        $this->load->view('diagnosis/result', $data);
    }
}
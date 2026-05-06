<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $schoolData = [
            'name' => 'SMP YUSTIAPURI',
            'students' => 37,
            'phone' => '(021) 5510287',
            'email' => 'smpyustiapuri17@gmail.com',
            'address' => 'QHJX+QFF, Jl. Danau Batur Raya, RT.5/RW.7, Bencongan Indah, Kecamatan Kelapa Dua, Kabupaten Tangerang, Banten 15810',
        ];

        $teachers = [
            ['name' => 'INTAN AMALIA, M.Pd', 'position' => 'Kepala Sekolah', 'image' => 'guru/intan.jpg'],
            ['name' => 'MILA KHAIRUNNISA, M.Pd', 'position' => 'Guru PAI', 'image' => 'guru/mila.jpg'],
            ['name' => 'LILIS SETIAWATI, S.Pd', 'position' => 'Guru IPA & PJOK', 'image' => 'guru/lilis.jpg'],
            ['name' => 'PANGANTI CATURINI, S.Pd', 'position' => 'Guru Bahasa Indonesia', 'image' => 'guru/panganti.jpg'],
            ['name' => 'FRANCISKA VIVI DAMAYANTI, S.Pd', 'position' => 'Guru IPA', 'image' => 'guru/franciska.jpg'],
            ['name' => 'WIGUNA TISCI DEWI, S.Pd', 'position' => 'Guru Matematika', 'image' => 'guru/wiguna.jpg'],
            ['name' => 'DWI NIDA WULANDARI, S.Pd', 'position' => 'Guru Bahasa Inggris & Conversation', 'image' => 'guru/dwi.jpg'],
            ['name' => 'DACHLIA MARYANI, A.Ma.Pd', 'position' => 'Guru TIK & Prakarya', 'image' => 'guru/dachlia.jpg'],
            ['name' => 'NAZMUDIN, S.Pd', 'position' => 'Guru PKN', 'image' => 'guru/nazmudin.jpg'],
        ];

        return view('pages.home', compact('schoolData', 'teachers'));
    }
}

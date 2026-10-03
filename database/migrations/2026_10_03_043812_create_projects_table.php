<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $projects = [ 
            [
                'title' => 'Sistem Informasi Akademik',
                'description' => 'Aplikasi berbasis web untuk mengelola data akademik mahasiswa, dosen, dan mata kuliah.',
                'teknologi' => 'Laravel, MySql',
                'image' => 'project1.jpg',
                'status' => 'selesai',
            ],
            [
                'title' => 'E-Commerce SEO Optimization',
                'description' => 'Aplikasi optimalisasi struktur heading dan indecing halaman web toko online',
                'teknologi' => 'PHP & Google search Console',
                'image' => 'project2.jpg',
                'status' => 'Inprogres',
            ],
            [
                'title' => 'Redesign Cover dan Branding',
                'description' => 'Perancangan element grafis personal branding dan design sampul buku rekayasa web',
                'teknologi' => 'Figma & Canva',
                'image' => 'project3.jpg',
                'status' => 'Selesai',
            ],
            [
                'title' => 'Portal Berita Mahasiswa',
                'description' => 'Platform publikasi artikel fdan kegiatan kampus berbasis web interaktif',
                'teknologi' => '',
                'image' => 'project4.jpg',
                'status' => 'Inprogres',
            ],
            [
                'title' => 'Aplikasi E-Perpustakaan',
                'description' => 'Sistem Manajemen peminjaman buku digital dan pengarsipan katalog online.',
                'teknologi' => 'CodeIgniter & Bootstrap',
                'image' => 'project5.jpg',
                'status' => 'Selesai',
            ],
            [
                'title' => 'Dashboard landing Page UMKM',
                'description' => 'Pembuatan profil usaha dan katalog produk lokal berbasis responsif mobile.',
                'teknologi' => 'PHP & Google search Console',
                'image' => 'project2.jpg',
                'status' => 'Inprogres',
            ],
            [
                'title' => 'E-Commerce SEO Optimization',
                'description' => 'Aplikasi optimalisasi struktur heading dan indecing halaman web toko online',
                'teknologi' => 'PHP & Google search Console',
                'image' => 'project2.jpg',
                'status' => 'Inprogres',
            ],

        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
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
                'teknologi' => 'Layavel & Bootstrap',
                'image' => 'project1.jpg',
                'status' => 'Selesai',
            ],
            [
                'title' => 'E-Commerce SEO Optimization',
                'description' => 'Aplikasi optilaisasi struktur heading dan indexing halaman web toko online',
                'teknologi' => 'PHP & Google Search Console',
                'image' => 'project2.jpg',
                'status' => 'In Progress',
            ],
            [
                'title' => 'Redesign Cover dan Branding',
                'description' => 'Perencanaan element grafis personal branding dan design sampul buku rekayasa web',
                'teknologi' => 'Figma & Canva',
                'image' => 'project3.jpg',
                'status' => 'Selesai',
            ],
            [
                'title' => 'Aplikasi E-perpustyakaan',
                'description' => 'Sistem manajemen peminjaman buku diifitak dan pengarsipan katalog onlinr',
                'teknologi' => 'Layavel & Bootstrap',
                'image' => 'project4.jpg',
                'status' => 'Selesai',
            ],
            [
                'title' =>'Aplikasi E-perpustyakaan',
                'description' => 'Sistem manajemen peminjaman buku diifitak dan pengarsipan katalog onlinr',
                'teknologi' => 'Layavel & Bootstrap',
                'image' => 'project5.jpg',
                'status' => 'In Progress',
            ],
            [
                'title' => 'Redesign Cover dan Branding',
                'description' => 'Perencanaan element grafis personal branding dan design sampul buku rekayasa web',
                'teknologi' => 'Figma & Canva',
                'image' => 'project6.jpg',
                'status' => 'Selesai',
            ],
            [
                'title' => 'Sistem Informasi Akademik',
                'description' => 'Aplikasi berbasis web untuk mengelola data akademik mahasiswa, dosen, dan mata kuliah.',
                'teknologi' => 'Layavel & Bootstrap',
                'image' => 'project7.jpg',
                'status' => 'Selesai',
            ],
            [
                'title' => 'E-Commerce SEO Optimization',
                'description' => 'Aplikasi optilaisasi struktur heading dan indexing halaman web toko online',
                'teknologi' => 'PHP & Google Search Console',
                'image' => 'project8.jpg',
                'status' => 'In Progress',
            ],
            [
                'title' => 'Redesign Cover dan Branding',
                'description' => 'Perencanaan element grafis personal branding dan design sampul buku rekayasa web',
                'teknologi' => 'Figma & Canva',
                'image' => 'project9.jpg',
                'status' => 'Selesai',
            ],
            [
                'title' => 'Sistem Informasi Akademik',
                'description' => 'Aplikasi berbasis web untuk mengelola data akademik mahasiswa, dosen, dan mata kuliah.',
                'teknologi' => 'Layavel & Bootstrap',
                'image' => 'project10.jpg',
                'status' => 'Selesai',
            ],
        ];

        foreach ($projects as $project)
            Project::create($project);
    }
}
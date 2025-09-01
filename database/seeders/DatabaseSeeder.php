<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Helpers\Sidebar;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Foundation\Auth\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->role();
        $this->user();
    }

    public function role()
    {
        Role::updateOrCreate(
            [
                'name' => 'admin'
            ],
            [
                'name' => 'admin',
                'access' => '[{"route":"dashboard","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]},{"route":"event","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]},{"route":"participant","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]},{"route":"question","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]},{"route":"answer","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]},{"route":"assesment","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]},{"route":"summary_assesment","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]},{"route":"role","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]},{"route":"user","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]}]',
            ]
        );

        Role::updateOrCreate(
            [
                'name' => 'manager'
            ],
            [
                'name' => 'manager',
                'access' => '[{"route":"dashboard","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]},{"route":"event","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]},{"route":"participant","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]},{"route":"question","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]},{"route":"answer","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]},{"route":"assesment","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]},{"route":"summary_assesment","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]}]',
            ]
        );
        Role::updateOrCreate(
            [
                'name' => 'penyelenggara'
            ],
            [
                'name' => 'penyelenggara',
                'access' => '[{"route":"dashboard","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]},{"route":"event","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]},{"route":"participant","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]},{"route":"question","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]},{"route":"answer","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]},{"route":"assesment","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]},{"route":"summary_assesment","access":["index","create","store","show","edit","update","destroy","listapi","import-excel-default","export-excel-default","export-excel-custom","export-pdf-default"]}]',
            ]
        );
        Role::updateOrCreate(
            [
                'name' => 'peserta'
            ],
            [
                'name' => 'peserta',
                'access' => '[{"route":"dashboard","access":["index"]},{"route":"participant","access":["index","listapi"]},{"route":"assesment","access":["index","listapi"]}]',
            ]
        );
    }


    

    public function user()
    {
        User::updateOrCreate(
            [
                'email' => 'admin@sampharindo.com',
            ],
            [
                'name' => 'Admin',
                'email' => 'admin@sampharindo.com',
                'password' => bcrypt('qwerty'),
                'role_id' => Role::where('name', 'admin')->first()->id,
            ]
        );
        // manager 1, pelaksana 1, peserta 10
        User::updateOrCreate(
            [
                'email' => 'kholik@sampharindo.com',
            ],
            [
                'name' => 'Kholik Nur Ahmad',
                'email' => 'kholik@sampharindo.com',
                'password' => bcrypt('qwerty'),
                'role_id' => Role::where('name', 'peserta')->first()->id,
            ]
        );
    }
}

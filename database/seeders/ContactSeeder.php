<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ContactSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('contact') -> insert([
            'nome' => 'João Silva',
            'email' => 'joao@example.com',
            'telefone' => '(00) 1234-5678',
            'data_nascimento' => '1990-11-23' 
        ]);
        DB::table('contact') -> insert([
            'nome' => 'Guilherme',
            'email' => 'guilherme@example.com',
            'telefone' => '(00) 2345-1232',
            'data_nascimento' => '2006-11-23' 
        ]);
    }
}

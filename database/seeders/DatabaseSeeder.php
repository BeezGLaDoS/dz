<?php

namespace Database\Seeders;

use App\Models\Status;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        
        foreach (Status::TITLES as $title) {
            Status::firstOrCreate(['title' => $title]);
        }

        
        User::firstOrNew(['login' => 'administrator'])->forceFill([
            'name' => 'Администратор',
            'middlename'=>'admin',
            'lastname' => 'MedLine',
            'login'=>'admin',
            'tel' => '+7(777)777 77 77',
            'email' => 'admin@medline.local',
            'password' => 'administrator', 
            'role' => 'admin',
            'email_verified_at' => now(),
        ])->save();
    }
}
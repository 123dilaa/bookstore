<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $cats = ['Fiksi','Non-Fiksi','Teknologi','Anak-Anak','Sejarah'];
        foreach ($cats as $c) {
            Category::create(['name'=>$c]);
        }
    }
}

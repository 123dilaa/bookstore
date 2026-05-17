<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;

class BookSeeder extends Seeder
{
    public function run()
    {
        $categories = Category::all();
        if ($categories->isEmpty()) return;

        $items = [
            ['title'=>'Belajar Laravel','author'=>'Author A','description'=>'Panduan dasar Laravel','price'=>99000,'cat_index'=>0,'stock'=>10],
            ['title'=>'Pemrograman PHP Lanjut','author'=>'Author B','description'=>'Materi lanjutan PHP','price'=>120000,'cat_index'=>1,'stock'=>5],
            ['title'=>'Anak Ceria','author'=>'Author C','description'=>'Buku anak bergambar','price'=>45000,'cat_index'=>3,'stock'=>20],
        ];

        foreach ($items as $it) {
            $category = $categories->get($it['cat_index']) ?? $categories->first();
            Book::updateOrCreate(
                ['title'=>$it['title']],
                [
                    'title'=>$it['title'],
                    'author'=>$it['author'],
                    'description'=>$it['description'],
                    'price'=>$it['price'],
                    'category_id'=>$category->id,
                    'stock'=>$it['stock']
                ]
            );
        }
    }
}

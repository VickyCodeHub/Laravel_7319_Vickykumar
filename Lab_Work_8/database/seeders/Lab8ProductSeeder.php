<?php
namespace Database\\Seeders;
use App\\Models\\LabProduct;
use Illuminate\\Database\\Seeder;
class Lab8ProductSeeder extends Seeder {
    public function run(): void {
        $items = [
            ['Laptop','Electronics',55000], ['Wireless Mouse','Electronics',650],
            ['Notebook','Stationery',80], ['Water Bottle','Accessories',250],
            ['Keyboard','Electronics',1200], ['Backpack','Accessories',1500],
            ['Pen Set','Stationery',120], ['Headphones','Electronics',2200],
            ['Desk Lamp','Home',900], ['Office Chair','Furniture',6500],
            ['USB Drive','Electronics',500], ['Calculator','Stationery',750]
        ];
        foreach ($items as [$name,$category,$price]) {
            LabProduct::create(['name'=>$name,'category'=>$category,'price'=>$price]);
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
  public function run()
{
 \App\Models\Room::insert([
 ['name'=>'Toba Indah', 'location'=>'Danau Toba', 'price'=>200000],
 ['name'=>'Toba Murah', 'location'=>'Danau Toba', 'price'=>150000],
 ['name'=>'Samosir View', 'location'=>'Samosir', 'price'=>250000],
 ['name'=>'Berastagi Villa','location'=>'Berastagi', 'price'=>300000],
 ]);
}

}

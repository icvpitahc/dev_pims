<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\DocumentRoute;
use File;

class DocumentRoutesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DocumentRoute::truncate();
        $json = File::get("database/data/document_routes.json");
        $data = json_decode($json);
            foreach ($data as $obj) 
            {
                DocumentRoute::create(array(
                    'id' => $obj->id,
                    'office_id' => $obj->office_id,
                    'document_route_name' => $obj->document_route_name
                ));
            }
    }
}

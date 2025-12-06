<?php

namespace Database\Seeders;

use App\Models\TypeDocument;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Nette\Utils\Type;

class TypeDocumentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        TypeDocument::create([
            'label' => 'PASSEPORT',
            'description' => 'International travel document',
        ]);

        TypeDocument::create([
            'label' => 'CARTE D\'IDENTITÉ',
            'description' => 'National identity card',
        ]);

        TypeDocument::create([
            'label' => 'PERMIS DE CONDUIRE',
            'description' => 'Driver\'s license',
        ]);

        TypeDocument::create([
            'label' => 'JUSTIFICATIF DE DOMICILE',
            'description' => 'Proof of address document',
        ]);

        TypeDocument::create([
            'label' => 'CARTE DE SÉJOUR',
            'description' => 'Residence permit card',
        ]);
    }
}

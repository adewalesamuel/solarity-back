<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use App\Solarity\ProductType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table("products")->insert([
            'img_url' => config('app.url') . '/storage/solar-panel-product.png' ,
            'img_url_list' => json_encode([config('app.url') . '/storage/solar-panel-product.png']),
            'name' => 'Solarity +',
            'slug' => Str::slug('solarity-plus'),
            'type' => ProductType::SERVICE,
            'primary_price' => 14.90,
            'other_price' => 37.20,
            'full_price' => 720,
            'first_deposit_amount' => 100,
            'discount_amount' => null,
            'discount_end_date' => null,
            'primary_period' => 36,
            'other_period' => 24,
            'full_period' => null,
            'details' => '1 panneau ( 1,90 m / 430 Watts )',
            'description' => "Nous sommes animés par la vision de vous rendre maîtres de votre consommation énergétique. Chez Solarity, nous croyons fermement en l&apos;autonomie énergétique individuelle comme moteur d&apos;un changement global. Nos solutions solaires visent à vous libérer de la dépendance aux énergies fossiles et aux variations de prix du marché, vous offrant ainsi une liberté et une sécurité financière accrues.

Garantie à vie
Installation offerte par nos installateurs Solarity.
Livraison gratuite en 2-3 jours ouvrables
Votre Kit Solaire Comprenant :
Votre Panneau Solaire 430w
Votre Ondulateur 400w
Votre Chassis
Connecteur Solarity.
Conditions générales :  Garantie satisfait ou remboursé de 30 jours",
            'excerpt' => 'Votre Kit Solarity tout en un, Plug and play. Mise en place seulement en 2 minutes.',
            'amount_in_stock' => 10,
            'feature_list' => json_encode([
                '1 Panneau',
                '1 Micro-onduleur',
                '1 Compteur Wifi',
                'Livraison + Installation'
            ]),
            'characteristic_list' => json_encode([
                'Panneau' => [
                    'Puissance' => 'Puissance',
                    'Rendement' => '206,5W/m2',
                    '120 demi-cellules' => 'Mono M10 PERC',
                    'Couleur' => 'Noir profond',
                    'Puissance garantie' => '80% à 25 ans',
                ],
                'Micro-onduleur' => [
                    'Rendement' => '99,8% (MPPT)',
                    'Indice de protection' => 'IP67',
                ],
                'Châssis' => [
                    'Couleur' => 'Aluminium anodisé',
                    'Inclinaison modulable' => 'Selon les angles',
                    'Implantation' => 'Sol / Mur / Balcon',
                    'H / L / P' => '75 / 190 / 120 cm',
                ]
            ]),
            'has_documents' => true,
            'technical_doc_url' => '',
            'product_category_id' => ProductCategory::firstOrFail()->id,
        ]);
    }
}

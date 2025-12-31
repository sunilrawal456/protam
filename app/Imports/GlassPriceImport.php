<?php

namespace App\Imports;

use App\Models\{GlassTypeDetails,GlassType,SpacerCategory,Spacer,Cuts,CutsDetail,Termination,TerminationDetail,Pieced,PiecedTypeDetails};
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Facades\Log;

class GlassPriceImport implements ToCollection
{
    private $headers = [
        0 => 'category',
        1 => 'product',
        2 => 'Thickness',
        3 => 'Protam Price',
        4 => 'Provider Price'
    ];

public function collection(Collection $rows)
    {
        $dataRows = $rows->slice(1)->toArray();
        foreach ($dataRows as $rowArray) {
        $row = $this->mapToAssociative((array)$rowArray);
            //adding glasstype
            if ($row['category'] == 'Vidrios' || $row['category'] == 'Espaciador'||$row['category'] == 'Terminaciones'||$row['category'] == 'Perforado') {
                $subcategory = GlassType::firstOrCreate(
                    ['name' => $row['product']],   // Product name unique rakha
                    ['category_id' => $row['category']]
                );
            
                GlassTypeDetails::updateOrCreate(
                    [
                        'glass_type_id' => $subcategory->id,
                        'thickness'     => $row['Thickness'] // yeh unique condition hogi
                    ],
                    [
                        // 'protam_price'   => is_numeric($row['Protam Price']) ? (int)$row['Protam Price'] : null,
                        // 'provider_price' => is_numeric($row['Provider Price']) ? (int)$row['Provider Price'] : null,
                        
                    'protam_price'   => isset($row['Protam Price']) ? (int)preg_replace('/[^\d]/', '', $row['Protam Price']): null,
                    'provider_price' => isset($row['Provider Price'])  ? (int)preg_replace('/[^\d]/', '', $row['Provider Price']) : null,

                    ]
                );
            }
            
            
           
           
           //adding spacer
             if ($row['category'] == 'Espaciador') {
                $subcategory = SpacerCategory::firstOrCreate(
                    ['name' => $row['product']]
                );
            
               
                Spacer::updateOrCreate(
                    [
                        'spacer_category_id' => $subcategory->id,
                        'thickness' => $row['Thickness']
                    ],
                    [
                        'protam_price'   => is_numeric($row['Protam Price']) ? (int)$row['Protam Price'] : null,
                        'provider_price' => is_numeric($row['Provider Price']) ? (int)$row['Provider Price'] : null,
                        'thickness'       => $row['Thickness']
                    ]
                );
            }

            
            // adding Termination
            if($row['category'] == 'Terminaciones') {
                $subcategory = Termination::firstOrCreate(
                    ['name' => $row['product']]
                );
            
                TerminationDetail::updateOrCreate(
                    [
                        'termination_id' => $subcategory->id,
                        'thickness' => $row['Thickness']
                    ],
                    [
                        'protam_price'   => is_numeric($row['Protam Price']) ? (int)$row['Protam Price'] : null,
                        'provider_price' => is_numeric($row['Provider Price']) ? (int)$row['Provider Price'] : null,
                        'thickness'       => $row['Thickness']
                    ]
                );
            }
        
        
        
           // adding Pieced
            if($row['category'] == 'Perforado') {
                $subcategory = Pieced::firstOrCreate(
                    ['name' => $row['product']]
                );
            
                PiecedTypeDetails::updateOrCreate(
                    [
                        'pieced_id' => $subcategory->id,
                        'thickness' => $row['Thickness']
                    ],
                    [
                        'protam_price'   => is_numeric($row['Protam Price']) ? (int)$row['Protam Price'] : null,
                        'provider_price' => is_numeric($row['Provider Price']) ? (int)$row['Provider Price'] : null,
                        'thickness'       => $row['Thickness']
                    ]
                );
            }
        
          
          
          
           //Adding cuts
            if($row['category'] == 'Perforado') {
                $subcategory = Cuts::firstOrCreate(
                    ['name' => $row['product']]
                );
            
                CutsDetail::updateOrCreate(
                    [
                        'cuts_id' => $subcategory->id,
                        'thickness' => $row['Thickness']
                    ],
                    [
                        'protam_price'   => is_numeric($row['Protam Price']) ? (int)$row['Protam Price'] : null,
                        'provider_price' => is_numeric($row['Provider Price']) ? (int)$row['Provider Price'] : null,
                        'thickness'       => $row['Thickness']
                    ]
                );
            }
           
           
           
           
           
            


       
    }
}




   protected function mapToAssociative(array $rowArray): array
    {
        $associative = [];
        foreach ($this->headers as $index => $header) {
            $associative[$header] = $rowArray[$index] ?? null;
        }
        return $associative;
    }


    protected function validateRow(array $row): bool
    {
        return isset($row['id'], $row['glass_type_id'], $row['thickness']) &&
               $row['id'] !== null && 
               $row['glass_type_id'] !== null && 
               $row['thickness'] !== null;
    }
}
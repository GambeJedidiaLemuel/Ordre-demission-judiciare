<?php
namespace App\Imports;
use App\Models\Fonctionnaire;
use Maatwebsite\Excel\Concerns\ToModel;

class FonctionnairesImport implements ToModel
{
    public function model(array $row)
    {
        return new Fonctionnaire([
            'nom' => $row[0],
            'prenom' => $row[1],
            'numsomme' => $row[2],
            'grade' => $row[3],
        ]);
    }
}

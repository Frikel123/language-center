<?php

namespace App\Http\Controllers;

use App\Models\Etudiant;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PDFController extends Controller
{
    public function generateEtudiantsPDF($groupId)
    {
        $etudiants = Etudiant::getEtudiantsByAGivenGroup($groupId);

        $data = [
            'title' => '',
            'date' => date('m/d/Y'),
            'etudiants' => $etudiants,
            'groupId' => $groupId
        ];

        $pdf = PDF::loadView('etudiants.pdf', $data);
        return $pdf->download('Etudiants.pdf');
    }
}

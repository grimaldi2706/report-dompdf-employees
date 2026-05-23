<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ReportController extends Controller
{
    private function get_data(){
        
        $path = public_path('files/employees.json');

        if (!file_exists($path)) {
            return [];
        }

        $json = file_get_contents($path);

        return json_decode($json, associative: true) ?? [];
    }

    private function info_data(array $data): array
    {
        $sumSalary = collect($data)->sum('salario');
        $countUsers = count($data);
        $avgSalary   = $countUsers > 0 ? $sumSalary / $countUsers : 0;

        $data = [
            'sumSalary' => number_format($sumSalary, 0, ',', '.'),
            'countUsers' => number_format($countUsers, 0, ',', '.'),
            'avgSalary'   => '$ ' . number_format($avgSalary, 0, ',', '.'),
        ];
        
        #dd($data);
        return $data;

    }

    public function index()
    {
        $data = $this->get_data();
        $info = $this->info_data($data);

        if (empty($data))
            return "Falta el archivo JSON con los datos. Por favor, crea un archivo en <code>public/files/employees.json</code><br>";
        
        return view('welcome', compact('data', 'info'));

    }
}

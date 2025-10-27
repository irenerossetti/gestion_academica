<?php

namespace App\Http\Controllers; // Asegúrate de que esto esté aquí

use App\Models\PeriodoAcademico; // 👈 1. Importar el modelo
use Illuminate\Http\Request;

class PeriodoAcademicoController extends Controller
{
    /**
     * Muestra una lista de los periodos.
     */
    public function index()
    {
        // 2. Buscar todos los periodos en la BD
        $periodos = PeriodoAcademico::all(); 

        // 3. Devolver la vista y pasarle los periodos
        return view('periodos.index', compact('periodos'));
    }

    /**
     * Muestra el formulario para crear un nuevo periodo.
     */
    public function create()
    {
        //
    }

    /**
     * Guarda un nuevo periodo en la base de datos.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Muestra un periodo específico.
     */
    public function show(PeriodoAcademico $periodoAcademico)
    {
        //
    }

    /**
     * Muestra el formulario para editar un periodo.
     */
    public function edit(PeriodoAcademico $periodoAcademico)
    {
        //
    }

    /**
     * Actualiza un periodo específico en la base de datos.
     */
    public function update(Request $request, PeriodoAcademico $periodoAcademico)
    {
        //
    }

    /**
     * Elimina un periodo específico de la base de datos.
     */
    public function destroy(PeriodoAcademico $periodoAcademico)
    {
        //
    }
}
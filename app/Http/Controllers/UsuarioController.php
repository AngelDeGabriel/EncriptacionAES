<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Usuario;

class UsuarioController extends Controller
{
    private $aesKey = 'clave_super_segura_1234';

    // lo del admin
    public function index()
    {
        $usuarios = DB::table('usuarios')
            ->select(
                'id',
                'nombre',
                'apellidos',
                DB::raw("AES_DECRYPT(UNHEX(curp), '{$this->aesKey}') as curp"),
                DB::raw("AES_DECRYPT(UNHEX(direccion), '{$this->aesKey}') as direccion"),
                'matricula',
                DB::raw("AES_DECRYPT(UNHEX(nss), '{$this->aesKey}') as nss"),
                DB::raw("AES_DECRYPT(UNHEX(folio_beca), '{$this->aesKey}') as folio_beca"),
                'created_at'
            )
            ->get();

        return view('usuarios.index', compact('usuarios'));
    }


    public function create()
    {
        return view('usuarios.create');
    }

    // donde se guardan los datos
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'curp' => 'required|string|max:18',
            'direccion' => 'required|string|max:255',
            'matricula' => 'required|string|max:20',
            'nss' => 'required|string|max:15',
        ]);

        
        $folio = 'BEC-' . strtoupper(substr(sha1(uniqid()), 0, 8));

        
        $id = DB::table('usuarios')->insertGetId([
            'nombre' => $request->nombre,
            'apellidos' => $request->apellidos,
            'curp' => DB::raw("HEX(AES_ENCRYPT('{$request->curp}', '{$this->aesKey}'))"),
            'direccion' => DB::raw("HEX(AES_ENCRYPT('{$request->direccion}', '{$this->aesKey}'))"),
            'matricula' => $request->matricula,
            'nss' => DB::raw("HEX(AES_ENCRYPT('{$request->nss}', '{$this->aesKey}'))"),
            'folio_beca' => DB::raw("HEX(AES_ENCRYPT('{$folio}', '{$this->aesKey}'))"),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        
        return redirect()->route('usuarios.show', $id);
    }

 
    public function show($id)
    {
        $usuario = DB::table('usuarios')
            ->select(
                'id',
                'nombre',
                'apellidos',
                DB::raw("AES_DECRYPT(UNHEX(curp), '{$this->aesKey}') as curp"),
                DB::raw("AES_DECRYPT(UNHEX(direccion), '{$this->aesKey}') as direccion"),
                'matricula',
                DB::raw("AES_DECRYPT(UNHEX(nss), '{$this->aesKey}') as nss"),
                DB::raw("AES_DECRYPT(UNHEX(folio_beca), '{$this->aesKey}') as folio_beca"),
                'created_at'
            )
            ->where('id', $id)
            ->first();

        return view('usuarios.show', compact('usuario'));
    }
}

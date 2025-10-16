<?php

namespace App\Http\Controllers;

use App\Models\Aluno;
use App\Models\Emprestimo;
use App\Models\Livro;
use Illuminate\Http\Client\Request;

class EmprestimoController extends Controller
{
  public function index()
  {
    $emprestimo = Emprestimo::with('aluno', 'livro')->get();
    return view('emprestimo.index', compact('emprestimo'));
  }

  public function create()
  {
    $alunos = Aluno::all();
    $livros = Livro::all();

    return view('emprestimo.create', compact('alunos', 'livros'));
  }

  public function store(Request $request)
  {
    $request->validate([
      'aluno_id' => 'required|exists:aluno,id',
      'livro_id' => 'required|exists:livro,id',
      'data_emprestimo' => 'required|date'
    ]);

    Emprestimo::create([
      'aluno_id' => $request->input('aluno_id'),
      'livro_id' => $request->input('livro_id'),
      'data_emprestimo' => $request->input('data_emprestimo')
    ]);

    return redirect()->route('emprestimo.index');
  }

  public function devolver(Emprestimo $emprestimo)
  {
    $emprestimo->update(['data_devolucao' => now()]);
    return redirect()->route('emprestimo.index')->with('success', 'Livro devolvido com sucesso!');
  }
}


@extends('layouts.app')

@section('slot')
  <div class="py-12">
    <div class="ma-w-7x1 mx-auto sm:px-6 lg:px-8">
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 bg-white dark:bg-gray-800">
          <h1 class="text-2x1 font-semibold text-gray-800 dark:text-gray-200 mb-6">
            Lista de Alunos
          </h1>
          <a href="{{ route('alunos.create') }}"
            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-4">
            Novo Aluno
          </a>

          <div class="overflow-x-auto">
            <table class="w-full divide-y divide-gray-200">
              <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                  <th scope="col"
                    class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID
                  </th>
                  <th scope="col"
                    class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nome
                  </th>
                  <th scope="col"
                    class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Email</th>
                  <th scope="col"
                    class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data
                    de Nascimento</th>
                  <th scope="col"
                    class="px-6 py-3 bg-gray-50 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                    Ações</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200">
                @foreach ($alunos as $aluno)
                  <tr>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $aluno->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $aluno->nome }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $aluno->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $aluno->data_nascimento->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <a href="{{ route('alunos.edit', $aluno) }}" class="text-indigo-600 hover:text-indigo-900">Editar</a>
                      <form action="{{ route('alunos.destroy', $aluno) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-red-600 hover:text-red-900 ml-2"
                          onclick="return confirm('Tem certeza que deseja excluir este aluno?')">Excluir</button>
                      </form>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
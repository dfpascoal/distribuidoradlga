@extends('layouts.app')
@section('title','Escolas')
@section('page-title','Escolas')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Lista de Escolas</h5>
    <a href="{{ route('schools.create') }}" class="btn btn-primary btn-sm">
        <i class="bi bi-plus-lg me-1"></i> Nova Escola
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nome</th>
                    <th class="d-none d-md-table-cell">Responsável</th>
                    <th class="d-none d-md-table-cell">Telefone</th>
                    <th class="d-none d-md-table-cell">Cidade/UF</th>
                    <th class="text-end">Ações</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($schools as $school)
                <tr>
                    <td>{{ $school->name }}</td>
                    <td class="d-none d-md-table-cell">{{ $school->responsible_name ?? '—' }}</td>
                    <td class="d-none d-md-table-cell">{{ $school->phone ?? '—' }}</td>
                    <td class="d-none d-md-table-cell">{{ $school->city }}{{ $school->state ? '/'.$school->state : '' }}</td>
                    <td class="text-end">
                        <a href="{{ route('schools.edit', $school) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <form action="{{ route('schools.destroy', $school) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Excluir esta escola?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Nenhuma escola cadastrada.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $schools->links() }}</div>
@endsection

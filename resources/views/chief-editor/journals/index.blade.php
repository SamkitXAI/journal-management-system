@extends('layouts.chief_editor_dashboard')

@section('content')
    <div class="container-fluid px-4">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h3 mb-0">Manage Journals</h1>
                    <a href="{{ route('chief-editor.journals.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Create New Journal
                    </a>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Cover</th>
                                <th>Name</th>
                                <th>Discipline</th>
                                <th>ISSN</th>
                                <th>Status</th>
                                <th>Active</th>
                                <th>Priority</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($journals as $journal)
                                <tr>
                                    <td>
                                        @if($journal->cover_image)
                                            <img src="{{ asset('storage/' . $journal->cover_image) }}" alt="{{ $journal->name }}"
                                                style="width: 50px; height: 70px; object-fit: cover; border-radius: 4px;">
                                        @else
                                            <div
                                                style="width: 50px; height: 70px; background: #e9ecef; border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                                <i class="bi bi-journal-richtext text-muted"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div>
                                            <strong>{{ $journal->name }}</strong><br>
                                            <small class="text-muted">{{ $journal->slug }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($journal->discipline)
                                            {{ $journal->discipline->name }}
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($journal->issn || $journal->e_issn)
                                            <small>
                                                @if($journal->issn)
                                                <div>ISSN: {{ $journal->issn }}</div>@endif
                                                @if($journal->e_issn)
                                                <div>E-ISSN: {{ $journal->e_issn }}</div>@endif
                                            </small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="badge {{ $journal->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                                            {{ ucfirst($journal->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <form action="{{ route('chief-editor.journals.toggle-status', $journal->id) }}"
                                            method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit"
                                                class="btn btn-sm {{ $journal->is_active ? 'btn-success' : 'btn-secondary' }}">
                                                <i class="bi bi-{{ $journal->is_active ? 'check-circle' : 'x-circle' }}"></i>
                                                {{ $journal->is_active ? 'Active' : 'Inactive' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td>{{ $journal->priority }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('chief-editor.journals.edit', $journal->id) }}"
                                                class="btn btn-sm btn-outline-primary" title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <a href="{{ route('journals.landing', $journal->slug) }}"
                                                class="btn btn-sm btn-outline-info" title="View Public Page" target="_blank">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <form action="{{ route('chief-editor.journals.destroy', $journal->id) }}"
                                                method="POST" class="d-inline"
                                                onsubmit="return confirm('Are you sure you want to delete this journal? This action cannot be undone.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="bi bi-journal-x display-4 text-muted d-block mb-3"></i>
                                        <p class="text-muted mb-3">No journals found</p>
                                        <a href="{{ route('chief-editor.journals.create') }}" class="btn btn-primary">
                                            <i class="bi bi-plus-circle me-2"></i>Create Your First Journal
                                        </a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@extends('layouts.chief_editor_dashboard')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0">Create New Journal</h1>
                <a href="{{ route('chief-editor.journals.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Back to Journals
                </a>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('chief-editor.journals.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <!-- Discipline -->
                    <div class="col-md-6 mb-3">
                        <label for="discipline_id" class="form-label">Discipline <span class="text-danger">*</span></label>
                        <select name="discipline_id" id="discipline_id" class="form-select @error('discipline_id') is-invalid @enderror" required>
                            <option value="">Select Discipline</option>
                            @foreach($disciplines as $discipline)
                                <option value="{{ $discipline->id }}" {{ old('discipline_id') == $discipline->id ? 'selected' : '' }}>
                                    {{ $discipline->name }}
                                    @if($discipline->category)
                                        ({{ $discipline->category->name }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('discipline_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Name -->
                    <div class="col-md-6 mb-3">
                        <label for="name" class="form-label">Journal Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" 
                               value="{{ old('name') }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Slug will be auto-generated from the name</small>
                    </div>

                    <!-- Editor in Chief -->
                    <div class="col-md-6 mb-3">
                        <label for="editor_in_chief" class="form-label">Editor in Chief</label>
                        <input type="text" name="editor_in_chief" id="editor_in_chief" 
                               class="form-control @error('editor_in_chief') is-invalid @enderror" 
                               value="{{ old('editor_in_chief') }}">
                        @error('editor_in_chief')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- ISSN -->
                    <div class="col-md-3 mb-3">
                        <label for="issn" class="form-label">ISSN</label>
                        <input type="text" name="issn" id="issn" class="form-control @error('issn') is-invalid @enderror" 
                               value="{{ old('issn') }}" placeholder="XXXX-XXXX">
                        @error('issn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- E-ISSN -->
                    <div class="col-md-3 mb-3">
                        <label for="e_issn" class="form-label">E-ISSN</label>
                        <input type="text" name="e_issn" id="e_issn" class="form-control @error('e_issn') is-invalid @enderror" 
                               value="{{ old('e_issn') }}" placeholder="XXXX-XXXX">
                        @error('e_issn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Short Description -->
                    <div class="col-12 mb-3">
                        <label for="short_description" class="form-label">Short Description</label>
                        <textarea name="short_description" id="short_description" rows="2" 
                                  class="form-control @error('short_description') is-invalid @enderror" 
                                  maxlength="500">{{ old('short_description') }}</textarea>
                        @error('short_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Brief summary (max 500 characters)</small>
                    </div>

                    <!-- Description -->
                    <div class="col-12 mb-3">
                        <label for="description" class="form-label">Full Description</label>
                        <textarea name="description" id="description" rows="5" 
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Cover Image -->
                    <div class="col-md-6 mb-3">
                        <label for="cover_image" class="form-label">Cover Image</label>
                        <input type="file" name="cover_image" id="cover_image" 
                               class="form-control @error('cover_image') is-invalid @enderror" accept="image/*">
                        @error('cover_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">JPG, PNG, GIF (max 2MB)</small>
                        <div id="imagePreview" class="mt-2" style="display:none;">
                            <img id="preview" src="" alt="Preview" style="max-width: 200px; max-height: 280px; border-radius: 8px;">
                        </div>
                    </div>

                    <!-- Access Type -->
                    <div class="col-md-3 mb-3">
                        <label for="access_type" class="form-label">Access Type <span class="text-danger">*</span></label>
                        <select name="access_type" id="access_type" class="form-select @error('access_type') is-invalid @enderror" required>
                            <option value="full" {{ old('access_type', 'full') == 'full' ? 'selected' : '' }}>Full Access</option>
                            <option value="abstract" {{ old('access_type') == 'abstract' ? 'selected' : '' }}>Abstract Only</option>
                        </select>
                        @error('access_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="col-md-3 mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Priority -->
                    <div class="col-md-3 mb-3">
                        <label for="priority" class="form-label">Priority</label>
                        <input type="number" name="priority" id="priority" class="form-control @error('priority') is-invalid @enderror" 
                               value="{{ old('priority', 0) }}" min="0">
                        @error('priority')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Lower number = higher priority</small>
                    </div>

                    <!-- Checkboxes -->
                    <div class="col-md-9 mb-3">
                        <div class="d-flex gap-4 align-items-center h-100">
                            <div class="form-check">
                                <input type="checkbox" name="is_paid" id="is_paid" class="form-check-input" value="1" 
                                       {{ old('is_paid') ? 'checked' : '' }}>
                                <label for="is_paid" class="form-check-label">Is Paid (Paywall)</label>
                            </div>
                            <div class="form-check">
                                <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" 
                                       {{ old('is_active', true) ? 'checked' : '' }}>
                                <label for="is_active" class="form-check-label">Is Active (Visible to Public)</label>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between">
                    <a href="{{ route('chief-editor.journals.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-x-circle me-1"></i>Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>Create Journal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Image preview
    document.getElementById('cover_image').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview').src = e.target.result;
                document.getElementById('imagePreview').style.display = 'block';
            }
            reader.readAsDataURL(file);
        }
    });
</script>
@endsection

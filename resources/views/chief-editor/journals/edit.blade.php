@extends('layouts.chief_editor_dashboard')

@section('content')
<div class="container-fluid px-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h1 class="h3 mb-0">Edit Journal</h1>
                <a href="{{ route('chief-editor.journals.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Back to Journals
                </a>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('chief-editor.journals.update', $journal->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Discipline -->
                    <div class="col-md-6 mb-3">
                        <label for="discipline_id" class="form-label">Discipline <span class="text-danger">*</span></label>
                        <select name="discipline_id" id="discipline_id" class="form-select @error('discipline_id') is-invalid @enderror" required>
                            <option value="">Select Discipline</option>
                            @foreach($disciplines as $discipline)
                                <option value="{{ $discipline->id }}" 
                                    {{ old('discipline_id', $journal->discipline_id) == $discipline->id ? 'selected' : '' }}>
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
                               value="{{ old('name', $journal->name) }}" required>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Slug -->
                    <div class="col-md-6 mb-3">
                        <label for="slug" class="form-label">Slug <span class="text-danger">*</span></label>
                        <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" 
                               value="{{ old('slug', $journal->slug) }}" required>
                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-warning"><i class="bi bi-exclamation-triangle"></i> Changing the slug will break existing links!</small>
                    </div>

                    <!-- Editor in Chief -->
                    <div class="col-md-6 mb-3">
                        <label for="editor_in_chief" class="form-label">Editor in Chief</label>
                        <input type="text" name="editor_in_chief" id="editor_in_chief" 
                               class="form-control @error('editor_in_chief') is-invalid @enderror" 
                               value="{{ old('editor_in_chief', $journal->editor_in_chief) }}">
                        @error('editor_in_chief')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- ISSN -->
                    <div class="col-md-3 mb-3">
                        <label for="issn" class="form-label">ISSN</label>
                        <input type="text" name="issn" id="issn" class="form-control @error('issn') is-invalid @enderror" 
                               value="{{ old('issn', $journal->issn) }}" placeholder="XXXX-XXXX">
                        @error('issn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- E-ISSN -->
                    <div class="col-md-3 mb-3">
                        <label for="e_issn" class="form-label">E-ISSN</label>
                        <input type="text" name="e_issn" id="e_issn" class="form-control @error('e_issn') is-invalid @enderror" 
                               value="{{ old('e_issn', $journal->e_issn) }}" placeholder="XXXX-XXXX">
                        @error('e_issn')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Short Description -->
                    <div class="col-12 mb-3">
                        <label for="short_description" class="form-label">Short Description</label>
                        <textarea name="short_description" id="short_description" rows="2" 
                                  class="form-control @error('short_description') is-invalid @enderror" 
                                  maxlength="500">{{ old('short_description', $journal->short_description) }}</textarea>
                        @error('short_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">Brief summary (max 500 characters)</small>
                    </div>

                    <!-- Description -->
                    <div class="col-12 mb-3">
                        <label for="description" class="form-label">Full Description</label>
                        <textarea name="description" id="description" rows="5" 
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $journal->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Cover Image -->
                    <div class="col-md-6 mb-3">
                        <label for="cover_image" class="form-label">Cover Image</label>
                        
                        @if($journal->cover_image)
                            <div class="mb-2">
                                <label class="form-label d-block">Current Image:</label>
                                <img src="{{ asset('storage/' . $journal->cover_image) }}" alt="Current cover" 
                                     style="max-width: 200px; max-height: 280px; border-radius: 8px;">
                            </div>
                        @endif
                        
                        <input type="file" name="cover_image" id="cover_image" 
                               class="form-control @error('cover_image') is-invalid @enderror" accept="image/*">
                        @error('cover_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <small class="text-muted">JPG, PNG, GIF (max 2MB) - Leave empty to keep current image</small>
                        <div id="imagePreview" class="mt-2" style="display:none;">
                            <label class="form-label d-block">New Image Preview:</label>
                            <img id="preview" src="" alt="Preview" style="max-width: 200px; max-height: 280px; border-radius: 8px;">
                        </div>
                    </div>

                    <!-- Access Type -->
                    <div class="col-md-3 mb-3">
                        <label for="access_type" class="form-label">Access Type <span class="text-danger">*</span></label>
                        <select name="access_type" id="access_type" class="form-select @error('access_type') is-invalid @enderror" required>
                            <option value="full" {{ old('access_type', $journal->access_type) == 'full' ? 'selected' : '' }}>Full Access</option>
                            <option value="abstract" {{ old('access_type', $journal->access_type) == 'abstract' ? 'selected' : '' }}>Abstract Only</option>
                        </select>
                        @error('access_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div class="col-md-3 mb-3">
                        <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                            <option value="active" {{ old('status', $journal->status) == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status', $journal->status) == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Priority -->
                    <div class="col-md-3 mb-3">
                        <label for="priority" class="form-label">Priority</label>
                        <input type="number" name="priority" id="priority" class="form-control @error('priority') is-invalid @enderror" 
                               value="{{ old('priority', $journal->priority) }}" min="0">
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
                                       {{ old('is_paid', $journal->is_paid) ? 'checked' : '' }}>
                                <label for="is_paid" class="form-check-label">Is Paid (Paywall)</label>
                            </div>
                            <div class="form-check">
                                <input type="checkbox" name="is_active" id="is_active" class="form-check-input" value="1" 
                                       {{ old('is_active', $journal->is_active) ? 'checked' : '' }}>
                                <label for="is_active" class="form-check-label">Is Active (Visible to Public)</label>
                            </div>
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <div class="d-flex justify-content-between">
                    <div>
                        <a href="{{ route('chief-editor.journals.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-x-circle me-1"></i>Cancel
                        </a>
                        <form action="{{ route('chief-editor.journals.destroy', $journal->id) }}" 
                              method="POST" 
                              class="d-inline ms-2"
                              onsubmit="return confirm('Are you sure you want to delete this journal? This action cannot be undone.');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-trash me-1"></i>Delete Journal
                            </button>
                        </form>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>Update Journal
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

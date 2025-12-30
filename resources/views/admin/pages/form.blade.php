@php
$page = $page ?? null;
@endphp

<div class="form-card">
    <div class="row g-3">
        <!-- Title -->
        <div class="col-md-6">
            <label class="form-label">Title <span class="text-danger">*</span></label>
            <input type="text" name="title" class="form-control" 
                value="{{ old('title', $page->title ?? '') }}" 
                placeholder="Enter title" required>
            @error('title')
                <div class="text-danger mt-1 small">{{ $message }}</div>
            @enderror
        </div>

        <!-- Identifier -->
        <div class="col-md-6">
            <label class="form-label">Identifier <span class="text-danger">*</span></label>
            <input type="text" name="identifier" class="form-control" 
                value="{{ old('identifier', $page->identifier ?? '') }}" 
                placeholder="Enter identifier" required>
            @error('identifier')
                <div class="text-danger mt-1 small">{{ $message }}</div>
            @enderror
        </div>

        <!-- Template -->
        <div class="col-md-6">
            <label class="form-label">Template</label>
            <input type="text" name="template" class="form-control" 
                value="{{ old('template', $page->template ?? '') }}" 
                placeholder="Enter template name">
            @error('template')
                <div class="text-danger mt-1 small">{{ $message }}</div>
            @enderror
        </div>

        <!-- Slug -->
        <div class="col-md-6">
            <label class="form-label">Slug (Auto generate)</label>
            <input type="text" name="slug" class="form-control" 
                value="{{ old('slug', $page->slug ?? '') }}" 
                placeholder="auto-generated-slug" id="slugField">
            @error('slug')
                <div class="text-danger mt-1 small">{{ $message }}</div>
            @enderror
        </div>

        <!-- Meta Title -->
        <div class="col-md-6">
            <label class="form-label">Meta Title</label>
            <input type="text" name="meta_title" class="form-control" 
                value="{{ old('meta_title', $page->meta_title ?? '') }}" 
                placeholder="Enter meta title">
            @error('meta_title')
                <div class="text-danger mt-1 small">{{ $message }}</div>
            @enderror
        </div>

        <!-- Meta Tags -->
        <div class="col-md-6">
            <label class="form-label">Meta Tags</label>
            <input type="text" name="meta_tag" class="form-control" 
                value="{{ old('meta_tag', $page->meta_tag ?? '') }}" 
                placeholder="Enter meta tags">
            @error('meta_tag')
                <div class="text-danger mt-1 small">{{ $message }}</div>
            @enderror
        </div>

        <!-- Meta Keywords -->
        <div class="col-md-6">
            <label class="form-label">Meta Keywords</label>
            <input type="text" name="meta_keywords" class="form-control" 
                value="{{ old('meta_keywords', $page->meta_keywords ?? '') }}" 
                placeholder="keyword1, keyword2, keyword3">
            @error('meta_keywords')
                <div class="text-danger mt-1 small">{{ $message }}</div>
            @enderror
        </div>

        <!-- Meta Description -->
        <div class="col-md-6">
            <label class="form-label">Meta Description</label>
            <textarea name="meta_description" class="form-control" rows="3" 
                placeholder="Enter meta description">{{ old('meta_description', $page->meta_description ?? '') }}</textarea>
            @error('meta_description')
                <div class="text-danger mt-1 small">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<style>
    .form-card {
        background: white;
        padding: 1.5rem;
        border-radius: 0.75rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .form-label {
        font-weight: 500;
        color: #334155;
        margin-bottom: 0.5rem;
        font-size: 0.875rem;
    }

    .form-control {
        border: 1px solid #e2e8f0;
        border-radius: 0.5rem;
        padding: 0.625rem 0.875rem;
        transition: all 0.2s;
    }

    .form-control:focus {
        border-color: var(--primary-color, #4f46e5);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        outline: none;
    }

    textarea.form-control {
        resize: vertical;
        min-height: 80px;
    }

    @media (max-width: 768px) {
        .form-card {
            padding: 1rem;
        }
    }
</style>

<script>
    // Auto-generate slug from title
    document.addEventListener('DOMContentLoaded', function() {
        const titleInput = document.querySelector('input[name="title"]');
        const slugInput = document.getElementById('slugField');
        
        if (titleInput && slugInput && !slugInput.value) {
            titleInput.addEventListener('input', function() {
                const slug = this.value
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '');
                slugInput.value = slug;
            });
        }
    });
</script>
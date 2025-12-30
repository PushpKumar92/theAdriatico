@extends('admin.layouts.main')

@section('title', 'Edit Tags')

@section('page-title', 'Edit Tags')

@section('page-description', 'Update meta tags and page configuration')

@section('content')
<div class="container-fluid">
    <form action="{{ route('pages.update', $page->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        @include('admin.pages.form', ['page' => $page])
        
        <div class="form-actions mt-4">
            <a href="{{ route('pages.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to List
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>Update Tags
            </button>
        </div>
    </form>
</div>

<style>
    .form-actions {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
        align-items: center;
    }

    .btn {
        padding: 0.625rem 1.25rem;
        border-radius: 0.5rem;
        font-weight: 500;
        transition: all 0.2s;
        border: none;
        display: inline-flex;
        align-items: center;
    }

    .btn-primary {
        background: var(--primary-color, #4f46e5);
        color: white;
    }

    .btn-primary:hover {
        background: #4338ca;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }

    .btn-outline-secondary {
        background: white;
        color: #64748b;
        border: 1px solid #e2e8f0;
    }

    .btn-outline-secondary:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }

    @media (max-width: 576px) {
        .form-actions {
            flex-direction: column;
            width: 100%;
        }

        .form-actions .btn {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endsection
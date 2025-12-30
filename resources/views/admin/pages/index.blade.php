@extends('admin.layouts.main')

@section('title', 'Tags Management')

@section('page-title', 'All Tags')

@section('page-description', 'Manage meta tags and page configurations')

@section('content')
<div class="container-fluid">
    <div class="table-card">
        <div class="table-header">
            <h2 class="table-title">Tags List</h2>
            <a href="{{ route('pages.create') }}" class="btn btn-success">
                <i class="fas fa-plus me-2"></i>Create New Tags
            </a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Identifier</th>
                        <th>Template</th>
                        <th>Slug</th>
                        <th>Meta Title</th>
                        <th>Meta Keywords</th>
                        <th>Meta Description</th>
                        <th>Meta Tags</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody id="pages-table-body">
                    <!-- JavaScript will populate this -->
                </tbody>
            </table>
        </div>

        <nav aria-label="Page navigation" class="mt-4">
            <ul class="pagination justify-content-center" id="pagination"></ul>
        </nav>
    </div>
</div>

<style>
    .table-card {
        background: white;
        border-radius: 0.75rem;
        padding: 1.5rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }

    .table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .table-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: #0f172a;
        margin: 0;
    }

    .btn-success {
        background: #10b981;
        color: white;
        padding: 0.625rem 1.25rem;
        border-radius: 0.5rem;
        font-weight: 500;
        transition: all 0.2s;
        border: none;
        display: inline-flex;
        align-items: center;
    }

    .btn-success:hover {
        background: #059669;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    .table-responsive {
        margin: 0 -1.5rem;
        padding: 0 1.5rem;
        overflow-x: auto;
    }

    .table {
        margin-bottom: 0;
        white-space: nowrap;
        min-width: 100%;
    }

    .table thead th {
        background: #f8fafc;
        color: #475569;
        font-weight: 600;
        font-size: 0.875rem;
        text-transform: uppercase;
        letter-spacing: 0.025em;
        border-bottom: 2px solid #e2e8f0;
        padding: 1rem 0.75rem;
        position: sticky;
        top: 0;
        z-index: 10;
    }

    .table tbody td {
        padding: 1rem 0.75rem;
        vertical-align: middle;
        color: #334155;
        border-bottom: 1px solid #e2e8f0;
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .table tbody tr {
        transition: background 0.2s;
    }

    .table tbody tr:hover {
        background: #f8fafc;
    }

    .btn-sm {
        padding: 0.375rem 0.75rem;
        font-size: 0.875rem;
        border-radius: 0.375rem;
        transition: all 0.2s;
        border: none;
    }

    .btn-success.btn-sm {
        background: #10b981;
        color: white;
    }

    .btn-success.btn-sm:hover {
        background: #059669;
    }

    .btn-danger.btn-sm {
        background: #ef4444;
        color: white;
    }

    .btn-danger.btn-sm:hover {
        background: #dc2626;
    }

    .action-buttons {
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
    }

    .pagination {
        margin-bottom: 0;
    }

    .page-link {
        color: var(--primary-color, #4f46e5);
        border: 1px solid #e2e8f0;
        padding: 0.5rem 0.75rem;
        margin: 0 0.125rem;
        border-radius: 0.375rem;
        transition: all 0.2s;
    }

    .page-link:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }

    .page-item.active .page-link {
        background: var(--primary-color, #4f46e5);
        border-color: var(--primary-color, #4f46e5);
        color: white;
    }

    /* Mobile Responsive */
    @media (max-width: 1200px) {
        .table tbody td {
            max-width: 150px;
        }
    }

    @media (max-width: 768px) {
        .table-card {
            padding: 1rem;
        }

        .table-responsive {
            margin: 0 -1rem;
            padding: 0 1rem;
        }

        .table-header {
            flex-direction: column;
            align-items: flex-start;
        }

        .btn-success {
            width: 100%;
            justify-content: center;
        }

        /* Card-style table for mobile */
        .table thead {
            display: none;
        }

        .table tbody {
            display: block;
        }

        .table tbody tr {
            display: block;
            margin-bottom: 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            padding: 1rem;
            background: white;
        }

        .table tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.5rem 0;
            border: none;
            text-align: right;
            max-width: 100%;
            white-space: normal;
            word-break: break-word;
        }

        .table tbody td:before {
            content: attr(data-label);
            font-weight: 600;
            color: #475569;
            text-align: left;
            flex: 0 0 40%;
            font-size: 0.875rem;
        }

        .table tbody td:last-child {
            border-top: 1px solid #e2e8f0;
            padding-top: 0.75rem;
            margin-top: 0.5rem;
        }

        .action-buttons {
            width: 100%;
            justify-content: flex-end;
        }
    }

    @media (max-width: 576px) {
        .pagination {
            font-size: 0.875rem;
        }

        .page-link {
            padding: 0.375rem 0.625rem;
        }
    }
</style>

<script>
const pages = @json($pages);
const itemsPerPage = 8;
let currentPage = 1;

// Laravel route URLs
const editBaseUrl = "{{ route('pages.edit', ':id') }}";
const deleteBaseUrl = "{{ route('pages.destroy', ':id') }}";
const csrfToken = "{{ csrf_token() }}";

// Sort by latest first
pages.sort((a, b) => b.id - a.id);

function paginateData(page) {
    currentPage = page;
    const start = (page - 1) * itemsPerPage;
    const end = start + itemsPerPage;
    const paginatedItems = pages.slice(start, end);
    renderTable(paginatedItems);
    renderPagination(pages.length, currentPage);
}

function renderTable(data) {
    const tbody = document.getElementById('pages-table-body');
    
    if (data.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="10" class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                    <p class="text-muted mb-0">No Tags Found</p>
                </td>
            </tr>
        `;
        return;
    }

    tbody.innerHTML = '';
    
    data.forEach(item => {
        const editUrl = editBaseUrl.replace(':id', item.id);
        const deleteUrl = deleteBaseUrl.replace(':id', item.id);
        
        tbody.innerHTML += `
            <tr>
                <td data-label="ID">${item.id}</td>
                <td data-label="Title">${item.title || '-'}</td>
                <td data-label="Identifier">${item.identifier || '-'}</td>
                <td data-label="Template">${item.template || '-'}</td>
                <td data-label="Slug">${item.slug || '-'}</td>
                <td data-label="Meta Title">${item.meta_title || '-'}</td>
                <td data-label="Meta Keywords">${item.meta_keywords ? (item.meta_keywords.length > 30 ? item.meta_keywords.substring(0, 30) + '...' : item.meta_keywords) : '-'}</td>
                <td data-label="Meta Description">${item.meta_description ? (item.meta_description.length > 40 ? item.meta_description.substring(0, 40) + '...' : item.meta_description) : '-'}</td>
                <td data-label="Meta Tags">${item.meta_tag || '-'}</td>
                <td data-label="Actions">
                    <div class="action-buttons">
                        <a href="${editUrl}" class="btn btn-sm btn-success">
                            <i class="fa-regular fa-pen-to-square"></i>
                        </a>
                        <form action="${deleteUrl}" method="POST" style="display:inline-block;" onsubmit="return confirm('Are you sure you want to delete this tag?')">
                            <input type="hidden" name="_token" value="${csrfToken}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        `;
    });
}

function renderPagination(totalItems, currentPage) {
    const pageCount = Math.ceil(totalItems / itemsPerPage);
    const pagination = document.getElementById('pagination');
    
    if (pageCount <= 1) {
        pagination.innerHTML = '';
        return;
    }

    let html = '';
    
    // Previous button
    html += `
        <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
            <button class="page-link" onclick="paginateData(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''}>
                <i class="fas fa-chevron-left"></i>
            </button>
        </li>
    `;

    // Page numbers
    for (let i = 1; i <= pageCount; i++) {
        if (i === 1 || i === pageCount || (i >= currentPage - 1 && i <= currentPage + 1)) {
            html += `
                <li class="page-item ${i === currentPage ? 'active' : ''}">
                    <button class="page-link" onclick="paginateData(${i})">${i}</button>
                </li>
            `;
        } else if (i === currentPage - 2 || i === currentPage + 2) {
            html += `
                <li class="page-item disabled">
                    <span class="page-link">...</span>
                </li>
            `;
        }
    }

    // Next button
    html += `
        <li class="page-item ${currentPage === pageCount ? 'disabled' : ''}">
            <button class="page-link" onclick="paginateData(${currentPage + 1})" ${currentPage === pageCount ? 'disabled' : ''}>
                <i class="fas fa-chevron-right"></i>
            </button>
        </li>
    `;

    pagination.innerHTML = html;
}

document.addEventListener('DOMContentLoaded', () => {
    paginateData(currentPage);
});
</script>
@endsection
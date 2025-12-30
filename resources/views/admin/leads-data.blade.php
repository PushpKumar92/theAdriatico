@extends('admin.layouts.main')

@section('title', 'Lead Management')

@section('page-title', 'Lead Data')

@section('page-description', 'Manage and download all your leads')

@section('content')
<div class="table-card">
    <div class="table-header">
        <h2 class="table-title">All Leads</h2>
        <a href="{{ route('leads.download') }}" class="btn btn-success">
            <i class="fas fa-download me-2"></i>Download Excel
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                   
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leads as $lead)
                <tr>
                    <td>{{ $lead->id }}</td>
                    <td>{{ $lead->name }}</td>
                    <td>{{ $lead->email }}</td>
                    <td>{{ $lead->phone }}</td>
                   
                    <td>{{ $lead->created_at->format('d-m-Y H:i A') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <i class="fas fa-inbox fa-3x text-muted mb-3 d-block"></i>
                        <p class="text-muted mb-0">No Leads Found</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($leads->hasPages())
    <div class="mt-4">
        {{ $leads->links() }}
    </div>
    @endif
</div>

<style>
    /* Additional responsive styles for lead table */
    @media (max-width: 1200px) {
        .table th:nth-child(5),
        .table td:nth-child(5),
        .table th:nth-child(6),
        .table td:nth-child(6) {
            max-width: 150px;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    }

    @media (max-width: 768px) {
        /* Stack table on mobile */
        .table-responsive {
            border: none;
        }

        .table {
            display: block;
            white-space: normal;
        }

        .table thead {
            display: none;
        }

        .table tbody {
            display: block;
        }

        .table tbody tr {
            display: block;
            margin-bottom: 1.5rem;
            border: 1px solid #e2e8f0;
            border-radius: 0.5rem;
            padding: 1rem;
            background: white;
        }

        .table tbody td {
            display: flex;
            justify-content: space-between;
            padding: 0.5rem 0;
            border: none;
            text-align: right;
        }

        .table tbody td:before {
            content: attr(data-label);
            font-weight: 600;
            color: #475569;
            text-align: left;
            flex: 0 0 40%;
        }

        /* Add data labels via inline style or JS */
    }
</style>

<script>
    // Add data-label attributes for mobile responsiveness
    document.addEventListener('DOMContentLoaded', function() {
        const labels = ['ID', 'Name', 'Email', 'Phone', 'Subject', 'Message', 'Date'];
        const rows = document.querySelectorAll('.table tbody tr');
        
        rows.forEach(row => {
            const cells = row.querySelectorAll('td');
            cells.forEach((cell, index) => {
                if (index < labels.length) {
                    cell.setAttribute('data-label', labels[index]);
                }
            });
        });
    });
</script>
@endsection
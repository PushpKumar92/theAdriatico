@extends('admin.layouts.main')

@section('title', 'Admin Dashboard')

@php
    $userName = Auth::user()->name ?? Auth::user()->email ?? 'Admin';
    // If only email is available, extract the name part before @
    if (strpos($userName, '@') !== false) {
        $userName = ucfirst(explode('@', $userName)[0]);
    }
@endphp
@section('page-title', "Welcome back")

@section('page-description', "Here's what's happening with your store today")


@section('page-description', "Here's what's happening with your store today")

@section('content')
<!-- Stats Cards Row -->
<div class="row g-3 g-md-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h6 class="mb-0">Total Leads</h6>
                <div class="stat-icon" style="width: 48px; height: 48px; background: #eff6ff; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-users" style="color: #3b82f6; font-size: 1.5rem;"></i>
                </div>
            </div>
            <h3 class="mb-0">{{ number_format($totalLeads ?? 0) }}</h3>
            <p class="text-muted mb-0 mt-2" style="font-size: 0.875rem;">
               
            </p>
        </div>
    </div>




<script>
    // Add data-label attributes for mobile responsiveness
    document.addEventListener('DOMContentLoaded', function() {
        const labels = ['ID', 'Name', 'Email', 'Phone', 'Date', 'Status'];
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
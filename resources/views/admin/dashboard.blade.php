@extends('layouts.admin')

@section('title', 'CRM Overview Dashboard')
@section('page_title', 'Dashboard Overview')

@section('content')
<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background-color: var(--white);
        padding: 24px;
        border-radius: var(--radius);
        box-shadow: var(--shadow);
        border: 1px solid var(--border-color);
        display: flex;
        align-items: center;
        gap: 16px;
    }

    .stat-icon {
        width: 54px; height: 54px;
        border-radius: var(--radius);
        background-color: rgba(240, 101, 41, 0.12);
        color: var(--primary);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.5rem;
    }

    .stat-info h3 {
        font-size: 1.8rem;
        color: var(--dark-bg);
    }

    .stat-info p {
        font-size: 0.85rem;
        color: var(--text-muted);
    }
</style>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="fa-solid fa-envelope"></i></div>
        <div class="stat-info">
            <h3>{{ $stats['enquiries'] }}</h3>
            <p>Total Enquiries ({{ $stats['new_enquiries'] }} new)</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class="fa-solid fa-helmet-safety"></i></div>
        <div class="stat-info">
            <h3>{{ $stats['services'] }}</h3>
            <p>Active Services</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class="fa-solid fa-tags"></i></div>
        <div class="stat-info">
            <h3>{{ $stats['packages'] }}</h3>
            <p>Pricing Packages</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon"><i class="fa-solid fa-camera"></i></div>
        <div class="stat-info">
            <h3>{{ $stats['gallery'] }}</h3>
            <p>Gallery Projects</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-envelope-open-text"></i> Recent Customer Enquiries</h3>
        <a href="{{ route('admin.enquiries.index') }}" class="btn-primary" style="padding: 6px 14px; font-size: 0.85rem;">View All</a>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Status</th>
                    <th>Message</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentEnquiries as $enquiry)
                    <tr>
                        <td>{{ $enquiry->created_at->format('M d, Y') }}</td>
                        <td><strong>{{ $enquiry->name }}</strong></td>
                        <td>{{ $enquiry->email }}</td>
                        <td>{{ $enquiry->phone }}</td>
                        <td>
                            <span style="padding: 4px 8px; border-radius: 4px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; background-color: {{ $enquiry->status === 'new' ? '#FDE8E8' : '#DEF7EC' }}; color: {{ $enquiry->status === 'new' ? '#9B1C1C' : '#03543F' }};">
                                {{ $enquiry->status }}
                            </span>
                        </td>
                        <td>{{ Str::limit($enquiry->message, 45) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #999; padding: 20px;">No enquiries received yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

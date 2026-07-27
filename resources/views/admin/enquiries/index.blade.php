@extends('layouts.admin')

@section('title', 'Contact Enquiries')
@section('page_title', 'Customer Enquiries & Messages')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-envelope"></i> Received Enquiries</h3>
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
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($enquiries as $enquiry)
                    <tr>
                        <td>{{ $enquiry->created_at->format('M d, Y H:i') }}</td>
                        <td><strong>{{ $enquiry->name }}</strong></td>
                        <td><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></td>
                        <td><a href="tel:{{ $enquiry->phone }}">{{ $enquiry->phone }}</a></td>
                        <td>
                            <form action="{{ route('admin.enquiries.status', $enquiry->id) }}" method="POST" style="display: inline;">
                                @csrf
                                <select name="status" onchange="this.form.submit()" style="padding: 4px 8px; border-radius: 4px; font-weight: 600; font-size: 0.8rem; border: 1px solid #DDD; background-color: {{ $enquiry->status === 'new' ? '#FDE8E8' : ($enquiry->status === 'in_progress' ? '#FEF08A' : '#DEF7EC') }};">
                                    <option value="new" {{ $enquiry->status === 'new' ? 'selected' : '' }}>NEW</option>
                                    <option value="in_progress" {{ $enquiry->status === 'in_progress' ? 'selected' : '' }}>IN PROGRESS</option>
                                    <option value="closed" {{ $enquiry->status === 'closed' ? 'selected' : '' }}>CLOSED</option>
                                </select>
                            </form>
                        </td>
                        <td>{{ $enquiry->message }}</td>
                        <td>
                            <form action="{{ route('admin.enquiries.destroy', $enquiry->id) }}" method="POST" onsubmit="return confirm('Delete this enquiry?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: #999; padding: 20px;">No enquiries received yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Work Process')
@section('page_title', 'Construction Work Process Steps')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-list-check"></i> Work Process Workflow</h3>
        <button class="btn-primary" onclick="openModal('addStepModal')"><i class="fa-solid fa-plus"></i> Add Process Step</button>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Step #</th>
                    <th>Title</th>
                    <th>Icon</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($steps as $st)
                    <tr>
                        <td><strong>Step {{ $st->step_number }}</strong></td>
                        <td><strong>{{ $st->title }}</strong></td>
                        <td><code>{{ $st->icon ?? 'N/A' }}</code></td>
                        <td>{{ Str::limit(strip_tags($st->description), 60) }}</td>
                        <td style="display: flex; gap: 8px;">
                            <button class="btn-edit" onclick="editStep({{ json_encode($st) }})"><i class="fa-solid fa-pen"></i> Edit</button>
                            <form action="{{ route('admin.process.destroy', $st->id) }}" method="POST" onsubmit="return confirm('Delete step?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger"><i class="fa-solid fa-trash"></i> Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #999; padding: 20px;">No process steps created yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal" id="addStepModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add Process Step</h3>
            <button class="close-btn" onclick="closeModal('addStepModal')">&times;</button>
        </div>
        <form action="{{ route('admin.process.store') }}" method="POST" style="padding: 24px;">
            @csrf
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 16px;">
                <div class="form-group">
                    <label>Step Number</label>
                    <input type="number" name="step_number" class="form-control" required value="1">
                </div>
                <div class="form-group">
                    <label>Step Title</label>
                    <input type="text" name="title" class="form-control" required placeholder="e.g. Consultation & Site Visit">
                </div>
            </div>

            <div class="form-group">
                <label>Icon Identifier</label>
                <input type="text" name="icon" class="form-control" placeholder="FaMapMarkerAlt">
            </div>

            <div class="form-group">
                <label>Description (WYSIWYG Rich Text)</label>
                <textarea name="description" class="form-control rich-editor" rows="3"></textarea>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-plus"></i> Add Process Step</button>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal" id="editStepModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit Process Step</h3>
            <button class="close-btn" onclick="closeModal('editStepModal')">&times;</button>
        </div>
        <form id="editStepForm" method="POST" style="padding: 24px;">
            @csrf
            @method('PUT')
            <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 16px;">
                <div class="form-group">
                    <label>Step Number</label>
                    <input type="number" name="step_number" id="edit_st_num" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Step Title</label>
                    <input type="text" name="title" id="edit_st_title" class="form-control" required>
                </div>
            </div>

            <div class="form-group">
                <label>Icon Identifier</label>
                <input type="text" name="icon" id="edit_st_icon" class="form-control">
            </div>

            <div class="form-group">
                <label>Description (WYSIWYG Rich Text)</label>
                <textarea name="description" id="edit_st_desc" class="form-control rich-editor" rows="3"></textarea>
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-floppy-disk"></i> Update Process Step</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.add('active'); }
    function closeModal(id) { document.getElementById(id).classList.remove('active'); }

    function editStep(st) {
        document.getElementById('editStepForm').action = '/admin/process/' + st.id;
        document.getElementById('edit_st_num').value = st.step_number || 1;
        document.getElementById('edit_st_title').value = st.title || '';
        document.getElementById('edit_st_icon').value = st.icon || '';
        document.getElementById('edit_st_desc').value = st.description || '';
        openModal('editStepModal');
    }
</script>
@endsection

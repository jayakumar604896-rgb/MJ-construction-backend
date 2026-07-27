@extends('layouts.admin')

@section('title', 'FAQs Management')
@section('page_title', 'Frequently Asked Questions')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fa-solid fa-circle-question"></i> FAQ Items</h3>
        <button class="btn-primary" onclick="openModal('addFaqModal')"><i class="fa-solid fa-plus"></i> Add FAQ</button>
    </div>
    <div class="card-body" style="padding: 0;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Sort</th>
                    <th>Question</th>
                    <th>Category</th>
                    <th>Answer</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($faqs as $f)
                    <tr>
                        <td>{{ $f->sort_order }}</td>
                        <td><strong>{{ $f->question }}</strong></td>
                        <td><span style="background: #E0F2FE; color: #0369A1; padding: 2px 8px; border-radius: 4px; font-size: 0.8rem;">{{ $f->category }}</span></td>
                        <td>{{ Str::limit(strip_tags($f->answer), 50) }}</td>
                        <td style="display: flex; gap: 8px;">
                            <button class="btn-edit" onclick="editFaq({{ json_encode($f) }})"><i class="fa-solid fa-pen"></i> Edit</button>
                            <form action="{{ route('admin.faqs.destroy', $f->id) }}" method="POST" onsubmit="return confirm('Delete FAQ item?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-danger"><i class="fa-solid fa-trash"></i> Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center; color: #999; padding: 20px;">No FAQ items created yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal" id="addFaqModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Add FAQ Item</h3>
            <button class="close-btn" onclick="closeModal('addFaqModal')">&times;</button>
        </div>
        <form action="{{ route('admin.faqs.store') }}" method="POST" style="padding: 24px;">
            @csrf
            <div class="form-group">
                <label>Question</label>
                <input type="text" name="question" class="form-control" required placeholder="e.g. What is the cost per sq.ft?">
            </div>

            <div class="form-group">
                <label>Category</label>
                <input type="text" name="category" class="form-control" placeholder="e.g. Pricing & Estimates">
            </div>

            <div class="form-group">
                <label>Answer (WYSIWYG Rich Text)</label>
                <textarea name="answer" class="form-control rich-editor" rows="4"></textarea>
            </div>

            <div class="form-group">
                <label>Sort Order</label>
                <input type="number" name="sort_order" class="form-control" value="1">
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-plus"></i> Add FAQ</button>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal" id="editFaqModal">
    <div class="modal-content">
        <div class="modal-header">
            <h3>Edit FAQ Item</h3>
            <button class="close-btn" onclick="closeModal('editFaqModal')">&times;</button>
        </div>
        <form id="editFaqForm" method="POST" style="padding: 24px;">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label>Question</label>
                <input type="text" name="question" id="edit_faq_q" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Category</label>
                <input type="text" name="category" id="edit_faq_cat" class="form-control">
            </div>

            <div class="form-group">
                <label>Answer (WYSIWYG Rich Text)</label>
                <textarea name="answer" id="edit_faq_ans" class="form-control rich-editor" rows="4"></textarea>
            </div>

            <div class="form-group">
                <label>Sort Order</label>
                <input type="number" name="sort_order" id="edit_faq_sort" class="form-control">
            </div>

            <button type="submit" class="btn-primary" style="width: 100%;"><i class="fa-solid fa-floppy-disk"></i> Update FAQ</button>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openModal(id) { document.getElementById(id).classList.add('active'); }
    function closeModal(id) { document.getElementById(id).classList.remove('active'); }

    function editFaq(f) {
        document.getElementById('editFaqForm').action = '/admin/faqs/' + f.id;
        document.getElementById('edit_faq_q').value = f.question || '';
        document.getElementById('edit_faq_cat').value = f.category || '';
        document.getElementById('edit_faq_ans').value = f.answer || '';
        document.getElementById('edit_faq_sort').value = f.sort_order || 1;
        openModal('editFaqModal');
    }
</script>
@endsection

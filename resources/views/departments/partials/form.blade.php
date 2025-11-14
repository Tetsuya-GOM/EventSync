<div class="mb-3">
    <label class="form-label">Department Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $department->name) }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Head Name</label>
    <input type="text" name="head_name" class="form-control" value="{{ old('head_name', $department->head_name) }}">
</div>

<div class="mb-3">
    <label class="form-label">Contact Info</label>
    <input type="text" name="contact_info" class="form-control" value="{{ old('contact_info', $department->contact_info) }}">
</div>

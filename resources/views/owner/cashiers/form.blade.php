<div class="col-md-6">
    <label class="form-label">Nama</label>
    <input class="form-control" name="name" value="{{ old('name', $cashier?->name) }}" required>
</div>
<div class="col-md-6">
    <label class="form-label">Email</label>
    <input class="form-control" type="email" name="email" value="{{ old('email', $cashier?->email) }}" required>
</div>
<div class="col-md-6">
    <label class="form-label">No. HP</label>
    <input class="form-control" name="phone" value="{{ old('phone', $cashier?->phone) }}">
</div>
<div class="col-md-6">
    <label class="form-label">Status</label>
    <div class="form-check form-switch mt-2">
        <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', $cashier?->is_active ?? true))>
        <label class="form-check-label" for="is_active">Aktif</label>
    </div>
</div>
<div class="col-md-6">
    <label class="form-label">Password</label>
    <input class="form-control" type="password" name="password" @required(! $cashier)>
</div>
<div class="col-md-6">
    <label class="form-label">Konfirmasi Password</label>
    <input class="form-control" type="password" name="password_confirmation" @required(! $cashier)>
</div>

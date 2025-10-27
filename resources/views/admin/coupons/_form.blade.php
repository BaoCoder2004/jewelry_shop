@csrf

<div class="mb-3">
    <label class="form-label">Tiêu đề *</label>
    <input type="text" name="title" class="form-control" value="{{ old('title', $coupon->title ?? '') }}" required>
</div>

<div class="mb-3">
    <label class="form-label">Mô tả</label>
    <textarea name="description" class="form-control">{{ old('description', $coupon->description ?? '') }}</textarea>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Loại giảm giá *</label>
        <select name="type" class="form-select" required>
            <option value="percent" {{ old('type', $coupon->type ?? '') === 'percent' ? 'selected' : '' }}>Phần trăm</option>
            <option value="fixed" {{ old('type', $coupon->type ?? '') === 'fixed' ? 'selected' : '' }}>Cố định</option>
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Giá trị *</label>
        <input type="number" name="value" class="form-control" value="{{ old('value', $coupon->value ?? '') }}" required>
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Giá trị đơn hàng tối thiểu</label>
        <input type="number" name="min_order" class="form-control" value="{{ old('min_order', $coupon->min_order ?? '') }}">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Số lượt sử dụng tối đa</label>
        <input type="number" name="max_uses" class="form-control" value="{{ old('max_uses', $coupon->max_uses ?? '') }}">
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Bắt đầu từ</label>
        <input type="date" name="starts_at" class="form-control" value="{{ old('starts_at', optional($coupon->starts_at ?? now())->format('Y-m-d')) }}">
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Kết thúc vào</label>
        <input type="date" name="ends_at" class="form-control" value="{{ old('ends_at', optional($coupon->ends_at ?? null)->format('Y-m-d')) }}">
    </div>
</div>

<div class="form-check form-switch mb-3">
    <input class="form-check-input" type="checkbox" id="activeSwitch" name="active" value="1" {{ old('active', $coupon->active ?? true) ? 'checked' : '' }}>
    <label class="form-check-label" for="activeSwitch">Kích hoạt mã giảm giá</label>
</div>

<button type="submit" class="btn btn-primary">Lưu</button>
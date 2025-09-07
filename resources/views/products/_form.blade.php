<div class="card shadow-sm border-0 mb-4">
  <div class="card-header bg-light">
    <h5 class="mb-0">{{ $buttonText === 'تحديث' ? 'تعديل المنتج' : 'إضافة منتج' }}</h5>
  </div>

  <div class="card-body p-4">
    <form method="POST" action="{{ $action }}">
      @csrf
      @if(!empty($method)) @method($method) @endif

      @if ($errors->any())
        <div class="alert alert-danger mb-3 rounded-3 shadow-sm">
          <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="mb-3">
        <label class="form-label fw-semibold">اسم المنتج</label>
        <input type="text" name="name" class="form-control rounded-3"
               value="{{ old('name', $product->name ?? '') }}" required minlength="3">
        @error('name')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">السعر</label>
        <input type="number" step="0.01" name="price" class="form-control rounded-3"
               value="{{ old('price', $product->price ?? '') }}" required min="0.01">
        @error('price')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">الوصف</label>
        <textarea name="description" class="form-control rounded-3" rows="3" required minlength="10">{{ old('description', $product->description ?? '') }}</textarea>
        @error('description')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label class="form-label fw-semibold">الحالة</label>
        @php $current = old('status', $product->status ?? 'active'); @endphp
        <select name="status" class="form-select rounded-3" required>
          <option value="active"   {{ $current==='active' ? 'selected' : '' }}>نشط</option>
          <option value="inactive" {{ $current==='inactive' ? 'selected' : '' }}>مُعطّل</option>
        </select>
        @error('status')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
      </div>

      <div class="d-flex justify-content-end">
        <a href="{{ route('products.index') }}" class="btn btn-outline-secondary me-2 rounded-3">رجوع</a>
        <button class="btn btn-primary rounded-3 px-4">{{ $buttonText }}</button>
      </div>
    </form>
  </div>
</div>

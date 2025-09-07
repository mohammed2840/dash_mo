@extends('layouts.adminkit')
@section('title','المنتجات')
@section('content')
<div class="container-fluid p-3">

  <h1 class="h4 mb-4 fw-bold text-dark"><i class="bi bi-box-seam me-2"></i>المنتجات</h1>

  @if(session('ok'))
    <div class="alert alert-success shadow-sm rounded-3">{{ session('ok') }}</div>
  @endif

  <div class="card shadow-sm border-0">
    <div class="card-header bg-light d-flex justify-content-between align-items-center rounded-top-3">
      <span class="fw-semibold">قائمة المنتجات</span>
      @auth
        @if(auth()->user()->hasVerifiedEmail())
          <a href="{{ route('products.create') }}" class="btn btn-sm btn-primary rounded-3">
            + إضافة عنصر
          </a>
        @endif
      @endauth
    </div>

    <div class="card-body p-3">
      <div class="table-responsive">
        <table class="table align-middle table-hover mb-0">
          <thead class="table-light">
            <tr>
              <th>الاسم</th>
              <th>السعر</th>
              <th class="d-none d-xl-table-cell">الوصف</th>
              <th>الحالة</th>
              <th class="text-center">إجراءات</th>
            </tr>
          </thead>
          <tbody>
            @forelse($products as $p)
              <tr>
                <td>{{ $p->name }}</td>
                <td>{{ number_format($p->price, 2) }}</td>
                <td class="d-none d-xl-table-cell text-truncate" style="max-width:300px">{{ $p->description }}</td>
                <td>
                  @if($p->status === 'active')
                    <span class="badge bg-success rounded-pill">نشط</span>
                  @else
                    <span class="badge bg-secondary rounded-pill">مُعطّل</span>
                  @endif
                </td>
                <td class="text-center">
                  @auth
                    @if(auth()->user()->hasVerifiedEmail())
                      <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-warning rounded-3 me-1">تعديل</a>
                      <form action="{{ route('products.destroy', $p) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('حذف هذا المنتج؟');">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger rounded-3">حذف</button>
                      </form>
                    @else
                      <span class="text-muted">عرض فقط</span>
                    @endif
                  @else
                    <span class="text-muted">عرض فقط</span>
                  @endauth
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="text-center text-muted py-4">لا توجد منتجات.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="mt-3">
        {{ $products->links() }}
      </div>
    </div>
  </div>
</div>
@endsection

@extends('layouts.adminkit')

@section('title' , config('app.name').' | الأصناف')

@section('content')
<main class="content">
	<div class="container-fluid p-0">

		{{-- تنبيه نجاح عام (إضافة/تعديل/حذف) --}}
		@if(session('ok'))
			<div class="alert alert-success mb-3">{{ session('ok') }}</div>
		@endif

		{{-- عنوان الصفحة --}}
		<div class="d-flex align-items-center justify-content-between mb-3">
			<h1 class="h3 mb-0"><strong>الأصناف</strong></h1>

			@auth
				@if(auth()->user()->hasVerifiedEmail())
					<a href="{{ route('products.create') }}" class="btn btn-primary">
						<i data-feather="plus" class="align-middle me-1"></i> إضافة صنف
					</a>
				@endif
			@endauth
		</div>

		{{-- رسائل حسب حالة الزائر/التحقّق --}}
		@guest
			<div class="alert alert-warning mb-4">
				أهلًا! لتصفح الأصناف وإدارتها، الرجاء <a href="{{ route('login') }}">تسجيل الدخول</a> أو
				<a href="{{ route('register') }}">إنشاء حساب</a> ثم تفعيل البريد الإلكتروني.
			</div>
		@endguest

		@auth
			@if(! auth()->user()->hasVerifiedEmail())
				<div class="alert alert-info mb-4">
					تم تسجيل دخولك، لكن بريدك غير مفعّل بعد. الرجاء تفعيل البريد لتتمكّن من إدارة الأصناف.
				</div>
			@endif
		@endauth

		{{-- بطاقة الجدول الرئيسية --}}
		<div class="card">
			<div class="card-header d-flex justify-content-between align-items-center">
				<h5 class="card-title mb-0">قائمة الأصناف</h5>

				{{-- مثال شريط أدوات بسيط (يمكن توسيعه لاحقًا) --}}
				<div class="d-flex gap-2">
					<a href="{{ url()->current() }}" class="btn btn-sm btn-outline-secondary">
						<i data-feather="refresh-ccw" class="align-middle me-1"></i> تحديث
					</a>

					@auth
						@if(auth()->user()->hasVerifiedEmail())
							<a href="{{ route('products.create') }}" class="btn btn-sm btn-primary">
								<i data-feather="plus" class="align-middle me-1"></i> إضافة
							</a>
						@endif
					@endauth
				</div>
			</div>

			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-hover table-nowrap mb-0 align-middle">
						<thead class="table-light">
							<tr>
								<th style="width: 110px;">الحالة</th>
								<th>الاسم</th>
								<th style="width: 140px;">السعر</th>
								<th class="d-none d-xl-table-cell">الوصف</th>
								<th style="width: 210px;">إجراءات</th>
							</tr>
						</thead>
						<tbody>
							@isset($products)
								@forelse($products as $p)
									<tr>
										<td>
											@php $isActive = $p->status === 'active'; @endphp
											<span class="badge {{ $isActive ? 'bg-primary' : 'bg-dark' }}">
												{{ $isActive ? 'نشط' : 'مُعطّل' }}
											</span>
										</td>

										<td class="fw-medium">
											{{ $p->name }}
											<div class="text-muted small mt-1 d-xl-none">
												{{ \Illuminate\Support\Str::limit($p->description, 60) }}
											</div>
										</td>

										<td>
											<span class="fw-semibold">{{ number_format($p->price, 2) }}</span>
										</td>

										<td class="d-none d-xl-table-cell text-truncate" style="max-width: 380px;">
											{{ $p->description }}
										</td>

										<td>
											@auth
												@if(auth()->user()->hasVerifiedEmail())
													<div class="d-flex gap-2">
														<a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-warning">
															<i data-feather="edit-2" class="align-middle me-1"></i> تحرير
														</a>
														<form action="{{ route('products.destroy', $p) }}" method="POST"
																class="d-inline"
																onsubmit="return confirm('حذف هذا الصنف؟');">
															@csrf
															@method('DELETE')
															<button class="btn btn-sm btn-danger">
																<i data-feather="trash-2" class="align-middle me-1"></i> حذف
															</button>
														</form>
													</div>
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
										<td colspan="5" class="text-center text-muted py-4">
											لا توجد أصناف مضافة بعد.
											@auth
												@if(auth()->user()->hasVerifiedEmail())
													<a href="{{ route('products.create') }}" class="ms-1">أضف أول صنف الآن</a>
												@endif
											@endauth
										</td>
									</tr>
								@endforelse
							@else
								<tr>
									<td colspan="5" class="text-center text-muted py-4">البيانات غير متاحة.</td>
								</tr>
							@endisset
						</tbody>
					</table>
				</div>
			</div>

			{{-- Pagination إن توفر --}}
			@if(isset($products) && method_exists($products, 'links'))
				<div class="card-footer">
					{{ $products->links() }}
				</div>
			@endif
		</div>

	</div>
</main>
@endsection

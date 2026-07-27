@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Danh sách sản phẩm</h2>

    <table class="table table-bordered table-striped mt-3">
        <thead>
            <tr>
                <th>Tên</th>
                <th>Giá</th>
                <th>Danh mục</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
            <tr>
                <td>{{ $p->name }}</td>
                <td>{{ number_format($p->price) }} đ</td>
                <!-- Sử dụng ?-> (Null Safe Operator) để tránh lỗi nếu sản phẩm chưa có danh mục -->
                <td>{{ $p->category?->name ?? 'Chưa phân loại' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Hiển thị thanh phân trang -->
    <div class="d-flex justify-content-center">
        {{ $products->links() }}
    </div>
</div>
@endsection
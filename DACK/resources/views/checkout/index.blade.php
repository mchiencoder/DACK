<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Checkout</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 10px;
        }

        th {
            background: #f2f2f2;
        }

        .total {
            font-size: 20px;
            font-weight: bold;
            margin-top: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #198754;
            color: white;
            border: none;
            cursor: pointer;
        }

        .error {
            padding: 10px;
            background: #f8d7da;
            color: #842029;
            margin-bottom: 20px;
        }

        .success {
            padding: 10px;
            background: #d1e7dd;
            color: #0f5132;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<h1>Xác nhận thanh toán</h1>

@if(session('error'))
    <div class="error">
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div class="success">
        {{ session('success') }}
    </div>
@endif

<table>

    <thead>
        <tr>
            <th>Sản phẩm</th>
            <th>Đơn giá</th>
            <th>Số lượng</th>
            <th>Thành tiền</th>
        </tr>
    </thead>

    <tbody>

        @foreach($cart as $item)

            <tr>
                <td>
                    {{ $item['name'] }}
                </td>

                <td>
                    {{ number_format($item['price']) }} VNĐ
                </td>

                <td>
                    {{ $item['quantity'] }}
                </td>

                <td>
                    {{ number_format($item['price'] * $item['quantity']) }} VNĐ
                </td>
            </tr>

        @endforeach

    </tbody>

</table>

<div class="total">
    Tổng tiền:
    {{ number_format($total) }} VNĐ
</div>

<br>

<form
    action="{{ route('checkout.process') }}"
    method="POST"
>
    @csrf

    <button
        type="submit"
        class="btn"
    >
        Xác nhận thanh toán
    </button>
</form>

</body>
</html>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <title>فاتورة رقم {{ $CartOrders->id }}</title>
    <style>
        @font-face {
            font-family: 'Amiri';
            src: url("{{ public_path('fonts/Amiri-Regular.ttf') }}") format('truetype');
        }

        body {
            font-family: 'Amiri', DejaVu Sans, sans-serif;
            direction: rtl;
            text-align: right;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table, th, td {
            border: 1px solid black;
            padding: 8px;
        }

        th {
            background-color: #f0f0f0;
        }
    </style>
</head>
<body>
    <h2>فاتورة طلب</h2>
    <p>العميل: {{ $CartOrders->user->name }}</p>
    <p>التاريخ: {{ $CartOrders->created_at->format('Y-m-d') }}</p>

    <table>
        <thead>
            <tr>
                <th>المنتج</th>
                <th>الكمية</th>
                <th>السعر</th>
                <th>الإجمالي</th>
            </tr>
        </thead>
        <tbody>
            {{-- @foreach($CartOrders as $item) --}}
                <tr>
                    <td>{{ $CartOrders->product->name }}</td>
                    <td>{{ $CartOrders->quantity }}</td>
                    <td>{{ $CartOrders->product->price }}</td>
                    <td>{{ $CartOrders->quantity * $CartOrders->product->price }}</td>
                </tr>
            {{-- @endforeach --}}
        </tbody>
    </table>

    {{-- <h3>الإجمالي الكلي: {{ $CartOrders->items->sum(fn($i) => $i->quantity * $i->product->price) }} جنيه</h3> --}}
</body>
</html>

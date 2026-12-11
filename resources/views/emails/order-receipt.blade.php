<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Pesanan {{ $order->order_code }}</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background-color: #f4f4f5; margin: 0; padding: 24px; color: #18181b;">
    <div style="max-width: 520px; margin: 0 auto; background: #ffffff; border-radius: 14px; border: 1px solid #e4e4e7; overflow: hidden;">
        <div style="padding: 24px; border-bottom: 1px solid #f4f4f5; text-align: center;">
            <h1 style="margin: 0; font-size: 20px; font-weight: 700; color: #18181b;">{{ $setting->cafe_name }}</h1>
            @if ($setting->address)
                <p style="margin: 4px 0 0; font-size: 12px; color: #71717a;">{{ $setting->address }}</p>
            @endif
            <p style="margin: 14px 0 0; font-size: 13px; font-weight: 600; color: #18181b;">
                Struk Pesanan #{{ $order->order_code }}
            </p>
            <p style="margin: 4px 0 0; font-size: 12px; color: #71717a;">
                {{ $order->created_at?->format('d M Y, H:i') }} WIB
            </p>
        </div>

        <div style="padding: 20px 24px; font-size: 13px;">
            <table style="width: 100%; border-collapse: collapse; margin-bottom: 16px;">
                <tr>
                    <td style="padding: 4px 0; color: #71717a;">Pemesan</td>
                    <td style="padding: 4px 0; text-align: right; font-weight: 600;">{{ $order->customer_name }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #71717a;">Tipe</td>
                    <td style="padding: 4px 0; text-align: right; font-weight: 500;">{{ $order->type_label }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #71717a;">Pembayaran</td>
                    <td style="padding: 4px 0; text-align: right; font-weight: 500;">{{ $order->payment_method_label }}</td>
                </tr>
                @if ($order->notes)
                    <tr>
                        <td style="padding: 4px 0; color: #71717a;">Catatan</td>
                        <td style="padding: 4px 0; text-align: right;">{{ $order->notes }}</td>
                    </tr>
                @endif
            </table>

            <div style="border-top: 1px dashed #e4e4e7; padding-top: 14px;">
                <table style="width: 100%; border-collapse: collapse;">
                    @foreach ($order->items as $item)
                        <tr>
                            <td style="padding: 6px 0; color: #27272a;">
                                {{ $item->menu_name }} <span style="color: #71717a;">&times;{{ $item->quantity }}</span>
                            </td>
                            <td style="padding: 6px 0; text-align: right; font-weight: 500;">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                    @if ($order->delivery_fee > 0)
                        <tr>
                            <td style="padding: 6px 0; color: #71717a;">Ongkos Kirim</td>
                            <td style="padding: 6px 0; text-align: right; font-weight: 500;">
                                Rp {{ number_format($order->delivery_fee, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endif
                </table>
            </div>

            <div style="border-top: 1px solid #e4e4e7; margin-top: 12px; padding-top: 12px; display: flex; justify-content: space-between;">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="font-size: 14px; font-weight: 700;">Total Pembayaran</td>
                        <td style="text-align: right; font-size: 16px; font-weight: 700;">
                            Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div style="padding: 16px 24px; background: #fafafa; border-top: 1px solid #f4f4f5; text-align: center; font-size: 12px; color: #71717a;">
            Terima kasih telah memesan di {{ $setting->cafe_name }}.
        </div>
    </div>
</body>
</html>

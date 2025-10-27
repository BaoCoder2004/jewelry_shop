<h3>Đơn #{{ $order->id }} đã thanh toán</h3>

<p>
  Tổng tiền: 
  {{ number_format(
      // Ưu tiên grand_total, không thì total_amount, cuối cùng fallback 0
      $order->grand_total
        ?? $order->total_amount
        ?? 0,
      0,    // không lấy phần thập phân
      ',',  // ký tự phân cách thập phân (không dùng khi decimals = 0)
      '.'   // ký tự ngăn cách hàng nghìn
  ) }} ₫
</p>

<p>Cảm ơn bạn.</p>

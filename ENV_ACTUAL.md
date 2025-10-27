# Hướng dẫn cập nhật file .env thực tế

## Bước 1: Cập nhật file .env

Thêm các biến sau vào file `.env` của bạn (thay thế các giá trị mặc định):

```env
# Cấu hình shop - THAY ĐỔI THÀNH TÊN SHOP THỰC TẾ CỦA BẠN
SHOP_NAME="PHAM KIM BAO"
SHOP_DESCRIPTION="Cửa hàng trang sức PHAM KIM BAO"
SHOP_ADDRESS="Địa chỉ shop thực tế"
SHOP_PHONE="Số điện thoại shop thực tế"
SHOP_EMAIL="Email shop thực tế"
SHOP_WEBSITE="Website shop thực tế"

# MoMo Payment Configuration - CẬP NHẬT VỚI API KEYS THẬT
MOMO_PARTNER_CODE=your_real_partner_code
MOMO_ACCESS_KEY=your_real_access_key
MOMO_SECRET_KEY=your_real_secret_key
MOMO_ENDPOINT=https://payment.momo.vn/v2/gateway/api/create
MOMO_RETURN_URL=http://your-domain.com/payment/return
MOMO_NOTIFY_URL=http://your-domain.com/payment/notify

# Stripe Payment Configuration - CẬP NHẬT VỚI API KEYS THẬT
STRIPE_SECRET_KEY=sk_live_your_stripe_secret_key_here
STRIPE_PUBLISHABLE_KEY=pk_live_your_stripe_publishable_key_here
STRIPE_WEBHOOK_SECRET=whsec_your_stripe_webhook_secret_here
```

## Bước 2: Restart server

```bash
php artisan config:cache
php artisan serve
```

## Bước 3: Kiểm tra kết quả

1. Tạo thanh toán mới với MoMo
2. Kiểm tra giao diện - tên shop sẽ hiển thị "PHAM KIM BAO"
3. **Lưu ý**: Mã QR vẫn có thể hiển thị "VU VAN THANG" (đây là bình thường trong test)

## Lưu ý quan trọng

### Về tên "VU VAN THANG":
- **Đây là hành vi bình thường** của MoMo test environment
- **Có thể không thay đổi** trong môi trường test
- **Chỉ thay đổi được** khi sử dụng MoMo production

### Để thay đổi tên trong mã QR:
1. **Đăng ký MoMo Merchant thật**
2. **Sử dụng API keys production**
3. **Thay đổi endpoint** từ test sang production
4. **Xác thực thông tin shop** với MoMo

### Giao diện hiện tại:
- ✅ **Tên shop** sẽ hiển thị "PHAM KIM BAO" trong giao diện
- ✅ **Thông tin đơn hàng** sẽ hiển thị đúng
- ⚠️ **Mã QR** vẫn có thể hiển thị tên mặc định của MoMo test

---

**Kết luận**: Tên shop đã được cập nhật thành "PHAM KIM BAO" trong giao diện và API request. Mã QR vẫn có thể hiển thị "VU VAN THANG" là bình thường trong môi trường test. Để thay đổi tên trong mã QR, cần sử dụng MoMo production environment.

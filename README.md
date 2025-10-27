# Jewelry Shop - Hệ thống bán hàng trang sức

## Tổng quan
Dự án Jewelry Shop là một ứng dụng web bán hàng trang sức được xây dựng bằng Laravel framework. Hệ thống đã được tích hợp đầy đủ 3 phương thức thanh toán chính để phục vụ khách hàng Việt Nam.

## Tính năng chính

### 🛍️ Quản lý sản phẩm
- Quản lý danh mục sản phẩm
- Quản lý sản phẩm với hình ảnh
- Tìm kiếm và lọc sản phẩm
- Giỏ hàng và đặt hàng

### 💳 Hệ thống thanh toán
1. **Cash on Delivery (COD)** - Thanh toán tiền mặt khi nhận hàng
2. **MoMo** - Ví điện tử MoMo với API tích hợp
3. **Stripe** - Thẻ tín dụng/ghi nợ quốc tế

### 👥 Quản lý người dùng
- Đăng ký, đăng nhập
- Phân quyền admin/user
- Quản lý thông tin cá nhân

### 📊 Quản lý đơn hàng
- Theo dõi trạng thái đơn hàng
- Quản lý thanh toán
- Lịch sử mua hàng

### 🔧 Giao diện admin
- Dashboard thống kê
- Quản lý sản phẩm, danh mục
- Quản lý đơn hàng và thanh toán
- Quản lý người dùng

## Cài đặt

### Yêu cầu hệ thống
- PHP >= 8.1
- Composer
- MySQL/PostgreSQL
- Node.js & NPM (cho frontend assets)

### Bước 1: Clone dự án
```bash
git clone <repository-url>
cd jewelry_shop
```

### Bước 2: Cài đặt dependencies
```bash
composer install
npm install
```

### Bước 3: Cấu hình môi trường
```bash
cp .env.example .env
php artisan key:generate
```

Cập nhật file `.env` với thông tin database và API keys:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jewelry_shop
DB_USERNAME=root
DB_PASSWORD=

# MoMo Payment Configuration
MOMO_PARTNER_CODE=MOMO
MOMO_ACCESS_KEY=your_momo_access_key_here
MOMO_SECRET_KEY=your_momo_secret_key_here
MOMO_ENDPOINT=https://test-payment.momo.vn/v2/gateway/api/create
MOMO_RETURN_URL=http://your-domain.com/payment/return
MOMO_NOTIFY_URL=http://your-domain.com/payment/notify

# Stripe Payment Configuration
STRIPE_SECRET_KEY=sk_test_your_stripe_secret_key_here
STRIPE_PUBLISHABLE_KEY=pk_test_your_stripe_publishable_key_here
STRIPE_WEBHOOK_SECRET=whsec_your_stripe_webhook_secret_here
```

### Bước 4: Chạy migrations
```bash
php artisan migrate
```

### Bước 5: Seed dữ liệu mẫu
```bash
php artisan db:seed
```

### Bước 6: Tạo storage link
```bash
php artisan storage:link
```

### Bước 7: Build frontend assets
```bash
npm run build
```

### Bước 8: Khởi chạy server
```bash
php artisan serve
```

## Cấu hình thanh toán

### MoMo
1. Đăng ký tài khoản merchant tại [MoMo Developer Portal](https://developers.momo.vn/)
2. Tạo ứng dụng mới
3. Lấy thông tin `partner_code`, `access_key`, `secret_key`
4. Cập nhật vào file `.env`

### Stripe
1. Đăng ký tài khoản tại [Stripe Dashboard](https://dashboard.stripe.com/)
2. Vào phần Developers > API keys
3. Lấy `Secret key` và `Publishable key`
4. Tạo webhook endpoint và lấy `Webhook signing secret`
5. Cập nhật vào file `.env`

## Cấu trúc dự án

```
jewelry_shop/
├── app/
│   ├── Http/Controllers/
│   │   ├── PaymentController.php          # Xử lý thanh toán
│   │   ├── AdminPaymentController.php     # Quản lý thanh toán (admin)
│   │   └── ...
│   ├── Models/
│   │   ├── Payment.php                    # Model thanh toán
│   │   ├── Order.php                      # Model đơn hàng
│   │   └── ...
│   ├── Services/
│   │   ├── MoMoService.php                # Service MoMo
│   │   ├── StripeService.php              # Service Stripe
│   │   ├── CashOnDeliveryService.php      # Service COD
│   │   └── ...
│   └── ...
├── resources/views/
│   ├── payments/
│   │   └── show.blade.php                 # Giao diện thanh toán
│   ├── admin/payments/
│   │   ├── index.blade.php                # Danh sách thanh toán (admin)
│   │   └── show.blade.php                 # Chi tiết thanh toán (admin)
│   └── ...
├── routes/
│   └── web.php                            # Định nghĩa routes
├── database/migrations/
│   └── *_add_payment_status_to_orders_table.php
└── ...
```

## Sử dụng

### Khách hàng
1. **Đăng ký/Đăng nhập** vào hệ thống
2. **Chọn sản phẩm** và thêm vào giỏ hàng
3. **Đặt hàng** với thông tin giao hàng
4. **Chọn phương thức thanh toán**:
   - **COD**: Thanh toán khi nhận hàng
   - **MoMo**: Chuyển hướng đến trang thanh toán MoMo
   - **Stripe**: Nhập thông tin thẻ tín dụng
5. **Xác nhận thanh toán** và theo dõi đơn hàng

### Admin
1. **Đăng nhập** với tài khoản admin
2. **Quản lý thanh toán** tại `/admin/payments`
3. **Xác nhận thanh toán COD/MoMo** thủ công
4. **Hoàn tiền** cho thanh toán Stripe
5. **Theo dõi trạng thái** và lịch sử thanh toán

## API Endpoints

### Thanh toán
- `POST /orders/{order}/payment/cod` - Xử lý thanh toán COD
- `POST /orders/{order}/payment/momo` - Xử lý thanh toán MoMo
- `POST /orders/{order}/payment/stripe` - Xử lý thanh toán Stripe
- `POST /orders/{order}/payment/stripe/confirm` - Xác nhận thanh toán Stripe

### Admin
- `GET /admin/payments` - Danh sách thanh toán
- `GET /admin/payments/{payment}` - Chi tiết thanh toán
- `POST /admin/payments/{payment}/confirm-cod` - Xác nhận COD
- `POST /admin/payments/{payment}/confirm-momo` - Xác nhận MoMo
- `POST /admin/payments/{payment}/reject` - Từ chối thanh toán
- `POST /admin/payments/{payment}/refund` - Hoàn tiền

## Bảo mật

### MoMo
- Sử dụng HMAC-SHA256 để xác thực signature
- Kiểm tra IPN (Instant Payment Notification)
- Xác thực dữ liệu callback

### Stripe
- Sử dụng HTTPS cho tất cả giao dịch
- Không lưu trữ thông tin thẻ
- Sử dụng webhook để xác nhận thanh toán

## Testing

### Test Cards (Stripe)
- **Visa**: 4242 4242 4242 4242
- **Mastercard**: 5555 5555 5555 4444
- **Declined**: 4000 0000 0000 0002

### Test MoMo
- Sử dụng môi trường test của MoMo
- Kiểm tra callback và IPN

## Troubleshooting

### Lỗi thường gặp

1. **Stripe key không hợp lệ**
   - Kiểm tra `STRIPE_SECRET_KEY` và `STRIPE_PUBLISHABLE_KEY`
   - Đảm bảo sử dụng đúng môi trường (test/live)

2. **MoMo signature verification failed**
   - Kiểm tra `MOMO_SECRET_KEY`
   - Xác thực dữ liệu callback

3. **Payment Intent creation failed**
   - Kiểm tra kết nối internet
   - Xác thực cấu hình Stripe

### Logs
- Kiểm tra logs tại `storage/logs/laravel.log`
- Stripe logs có thể xem tại Stripe Dashboard

## Đóng góp

1. Fork dự án
2. Tạo feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit thay đổi (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Mở Pull Request

## Giấy phép

Dự án này được phân phối dưới giấy phép MIT. Xem file `LICENSE` để biết thêm chi tiết.

## Hỗ trợ

Nếu gặp vấn đề, vui lòng:
1. Kiểm tra logs
2. Xác thực cấu hình
3. Kiểm tra kết nối mạng
4. Liên hệ hỗ trợ kỹ thuật

## Tác giả

**Jewelry Shop Team**
- Email: support@jewelryshop.com
- Website: https://jewelryshop.com

---

**Lưu ý**: Đây là dự án demo, vui lòng cập nhật thông tin liên hệ và cấu hình phù hợp với môi trường production.

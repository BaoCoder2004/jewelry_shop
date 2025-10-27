# Cấu hình biến môi trường cho hệ thống thanh toán

## Thêm các biến sau vào file `.env` của bạn:

```env
# MoMo Payment Configuration
MOMO_PARTNER_CODE=MOMO
MOMO_ACCESS_KEY=your_momo_access_key_here
MOMO_SECRET_KEY=your_momo_secret_key_here
MOMO_ENDPOINT=https://test-payment.momo.vn/v2/gateway/api/create
MOMO_RETURN_URL=http://your-domain.com/payment/return
MOMO_NOTIFY_URL=http://your-domain.com/payment/notify
MOMO_PARTNER_NAME=Jewelry Shop
MOMO_STORE_ID=JewelryShop

# Stripe Payment Configuration
STRIPE_SECRET_KEY=sk_test_your_stripe_secret_key_here
STRIPE_PUBLISHABLE_KEY=pk_test_your_stripe_publishable_key_here
STRIPE_WEBHOOK_SECRET=whsec_your_stripe_webhook_secret_here
```

## Hướng dẫn lấy API keys:

### MoMo:
1. Đăng ký tài khoản merchant tại [MoMo Developer Portal](https://developers.momo.vn/)
2. Tạo ứng dụng mới
3. Lấy thông tin `partner_code`, `access_key`, `secret_key`
4. Cập nhật vào file `.env`

### Stripe:
1. Đăng ký tài khoản tại [Stripe Dashboard](https://dashboard.stripe.com/)
2. Vào phần Developers > API keys
3. Lấy `Secret key` và `Publishable key`
4. Tạo webhook endpoint và lấy `Webhook signing secret`
5. Cập nhật vào file `.env`

## Lưu ý:
- Sử dụng test keys cho môi trường development
- Sử dụng live keys cho môi trường production
- Đảm bảo bảo mật các secret keys
- Không commit file `.env` vào git repository

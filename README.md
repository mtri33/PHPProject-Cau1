# PHP Bookstore — Nhà Sách Công Nghệ

Website bán sách đơn giản viết bằng PHP 8.2 (không cần database ngoài), có tìm kiếm, lọc theo danh mục, xem chi tiết sách và giỏ hàng bằng Session.

## Chạy local

```powershell
cd D:\BaiTap\PHPProject
php -S localhost:8000
```

Mở trình duyệt tại: `http://localhost:8000`

## Đưa lên GitHub & Cấu hình CI/CD

1. Tạo repository mới trên GitHub và push thư mục `PHPProject` lên nhánh `main`:
   ```powershell
   git init
   git add .
   git commit -m "Initial PHP Bookstore with GitHub Actions CI/CD"
   git branch -M main
   git remote add origin <URL_REPO_CUA_BAN>
   git push -u origin main
   ```
2. Chọn 1 trong 2 cách deploy tự động qua `.github/workflows/deploy.yml`:
   - **Cách 1 — Hosting PHP qua FTP (InfinityFree, 000webhost, cPanel...)**:
     Thêm các Secrets trong GitHub Repo (`Settings -> Secrets and variables -> Actions`):
     - `FTP_SERVER` (ví dụ `ftpupload.net`)
     - `FTP_USERNAME`
     - `FTP_PASSWORD`
     - `FTP_SERVER_DIR` (ví dụ `/htdocs/` hoặc để trống nếu mặc định)
   - **Cách 2 — Hosting Docker trên Render**:
     Tạo Web Service trên Render kết nối repo (chọn Docker, Render dùng `Dockerfile` có sẵn), sau đó thêm secret `RENDER_DEPLOY_HOOK_URL` vào GitHub Repo.

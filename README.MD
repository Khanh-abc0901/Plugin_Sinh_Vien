# Student Manager WordPress Plugin

Một plugin WordPress chuyên nghiệp để quản lý thông tin sinh viên, hỗ trợ Custom Post Type, Meta Boxes bảo mật và hiển thị danh sách qua Shortcode.

## ✨ Tính năng nổi bật
- **Quản lý Sinh viên**: Menu riêng trong WordPress Dashboard.
- **Dữ liệu bổ sung**: Lưu trữ MSSV, Lớp/Chuyên ngành, Ngày sinh.
- **Bảo mật**: Sử dụng Nonce và Sanitization để bảo vệ dữ liệu.
- **Hiển thị Premium**: Giao diện bảng hiện đại, chuẩn UI/UX cao cấp.

## 🚀 Cài đặt & Sử dụng
1. Tải thư mục `student-manager` vào thư mục `/wp-content/plugins/` của bạn.
2. Kích hoạt plugin trong mục **Plugins** của WordPress.
3. Vào mục **Sinh viên** > **Thêm mới** để nhập dữ liệu sinh viên.
4. Chèn shortcode sau vào bất kỳ trang (Page) hoặc bài viết nào:
   ```text
   [danh_sach_sinh_vien]
   ```

## 📂 Cấu trúc thư mục
- `student-manager.php`: File chính của plugin.
- `includes/`: Chứa các class xử lý logic (CPT, Meta Boxes, Shortcode).
- `assets/css/`: Chứa file style cho giao diện frontend.

## 📸 Kết quả (Preview)
*(Lưu ý: Đây là mô tả giao diện vì hệ thống generate ảnh đang bảo trì)*
- **Backend**: Menu "Sinh viên" với icon Dashicons chuyên nghiệp. Form nhập liệu gọn gàng, chia trường rõ ràng.
![alt text](sv1.png)
- **Frontend**: Bảng danh sách với header Gradient xanh Indigo, font chữ Inter hiện đại, có hiệu ứng hover mượt mà và bo góc 16px.
![alt text](sv2.png)
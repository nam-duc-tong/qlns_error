// Xác nhận xóa
function confirmDelete() {
    return confirm('Bạn có chắc chắn muốn xóa nhân viên này?');
}

// Format số tiền
function formatMoney(amount) {
    return new Intl.NumberFormat('vi-VN', { style: 'currency', currency: 'VND' }).format(amount);
}

// Validate form
document.addEventListener('DOMContentLoaded', function() {
    // Thêm hiệu ứng cho các button
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('mouseenter', function() {
            this.style.transform = 'scale(1.05)';
        });
        button.addEventListener('mouseleave', function() {
            this.style.transform = 'scale(1)';
        });
    });
    
    // Validate email
    const emailInputs = document.querySelectorAll('input[type="email"]');
    emailInputs.forEach(input => {
        input.addEventListener('blur', function() {
            const email = this.value;
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email) && email !== '') {
                alert('Email không hợp lệ!');
                this.focus();
            }
        });
    });
});
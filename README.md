# SalePro - Advanced POS System with Wish Money Integration

## 🚀 **Partnership: Ali & LionCoder**

This project is a collaborative effort between **Ali** and **LionCoder** to create an advanced Point of Sale (POS) system with integrated payment gateways including the innovative **Wish Money QR Code Payment System**.

---

## 📋 **Project Overview**

SalePro is a comprehensive Laravel-based POS system that includes:

- **Complete POS Management**
- **Inventory Management**
- **Customer Management**
- **Multi-Payment Gateway Support**
- **Wish Money QR Code Integration** (NEW!)
- **Multi-language Support**
- **E-commerce Integration**
- **Advanced Reporting**

---

## 🆕 **Latest Feature: Wish Money Payment Integration**

### **What is Wish Money?**
Wish Money is a mobile payment solution that allows customers to make payments by scanning QR codes with their mobile app.

### **How It Works:**
1. Customer selects "Wish Money" payment method
2. System generates QR code with payment details
3. Customer scans QR code with Wish Money app
4. Payment is processed instantly

### **Features Added:**
- ✅ QR Code Generation
- ✅ Payment Processing Integration
- ✅ POS Interface Integration
- ✅ Admin Configuration Panel
- ✅ Mobile-Optimized QR Display

---

## 🛠 **Technology Stack**

- **Backend:** Laravel 10
- **Frontend:** Bootstrap, jQuery
- **Database:** MySQL
- **Payment Gateways:** Stripe, PayPal, Razorpay, **Wish Money**
- **QR Code Generation:** SimpleSoftwareIO/QrCode
- **Additional:** WooCommerce Integration, Multi-language Support

---

## 📦 **Installation**

### **Requirements:**
- PHP 8.2+
- MySQL 5.7+
- Composer
- Node.js & NPM

### **Setup Steps:**

1. **Clone the repository:**
```bash
git clone https://github.com/your-username/salepro-wishmoney.git
cd salepro-wishmoney
```

2. **Install dependencies:**
```bash
composer install
npm install
```

3. **Environment setup:**
```bash
cp .env.example .env
php artisan key:generate
```

4. **Database setup:**
```bash
php artisan migrate
php artisan db:seed
```

5. **Configure Wish Money:**
   - Go to Settings → Payment Gateways
   - Find "Wish Money" and enter your phone number
   - Enable in POS Settings

---

## 🎯 **Wish Money Configuration**

### **Admin Setup:**
1. Navigate to **Settings → Payment Gateways**
2. Find **"Wish Money"** in the list
3. Enter your **phone number** (e.g., +1234567890)
4. Save configuration

### **POS Setup:**
1. Go to **Settings → POS Settings**
2. Check **"Wish Money"** in Payment Options
3. Save settings

### **Usage:**
1. Create a sale in POS
2. Select **"Wish Money"** as payment method
3. QR code will be generated automatically
4. Customer scans with Wish Money app

---

## 🔧 **Development**

### **Project Structure:**
```
app/
├── Payment/
│   └── WishMoneyPayment.php    # Wish Money payment class
├── Services/
│   └── PaymentService.php      # Updated payment service
└── Http/Controllers/
    └── SaleController.php      # Updated with Wish Money logic

resources/views/
├── backend/sale/
│   └── pos.blade.php          # Updated POS interface
└── backend/setting/
    └── pos_setting.blade.php  # Updated settings

database/migrations/
└── 2025_09_05_191236_add_wish_money_gateway.php
```

### **Key Files Modified:**
- `app/Payment/WishMoneyPayment.php` - New payment class
- `app/Services/PaymentService.php` - Added Wish Money support
- `app/Http/Controllers/SaleController.php` - Payment processing logic
- `resources/views/backend/sale/pos.blade.php` - UI integration
- `resources/views/backend/setting/pos_setting.blade.php` - Settings

---

## 🚀 **Features**

### **Core POS Features:**
- Product Management
- Inventory Tracking
- Customer Management
- Sales Processing
- Multi-warehouse Support
- Barcode Scanning
- Receipt Printing

### **Payment Gateways:**
- Cash
- Credit Card (Stripe)
- PayPal
- Razorpay
- **Wish Money (QR Code)** ⭐
- Gift Cards
- Bank Transfer

### **Advanced Features:**
- Multi-language Support
- E-commerce Integration
- Advanced Reporting
- User Management
- Role-based Access
- Backup & Restore

---

## 📱 **Wish Money Integration Details**

### **QR Code Format:**
```
wishmoney://pay?phone=PHONE&amount=AMOUNT&reference=REFERENCE
```

### **Example:**
```
wishmoney://pay?phone=+1234567890&amount=25.50&reference=SALEPRO-20250905123456
```

### **Technical Implementation:**
- Uses `SimpleSoftwareIO/QrCode` package
- Generates PNG QR codes (300x300px)
- Stores QR codes in `storage/app/public/whishmoney/`
- Mobile-optimized display

---

## 🤝 **Partnership Information**

### **Collaborators:**
- **Ali** - Project Lead & Integration Specialist
- **LionCoder** - Development Partner & Technical Advisor

### **Project Goals:**
- Create a modern, efficient POS system
- Integrate innovative payment solutions
- Provide excellent user experience
- Support multiple payment methods
- Ensure scalability and maintainability

---

## 📄 **License**

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 🆘 **Support**

For support and questions:
- **Ali:** [Your Contact Information]
- **LionCoder:** [LionCoder Contact Information]
- **Issues:** [GitHub Issues](https://github.com/your-username/salepro-wishmoney/issues)

---

## 🎉 **Acknowledgments**

- Laravel Framework
- Bootstrap
- SimpleSoftwareIO/QrCode
- All contributors and testers
- **Special thanks to LionCoder for the partnership!**

---

## 📈 **Roadmap**

### **Completed:**
- ✅ Core POS functionality
- ✅ Wish Money integration
- ✅ Multi-payment gateway support
- ✅ Admin panel
- ✅ Mobile responsiveness

### **Upcoming:**
- 🔄 Advanced analytics
- 🔄 Mobile app
- 🔄 API development
- 🔄 Multi-tenant support
- 🔄 Advanced reporting

---

**Built with ❤️ by Ali & LionCoder**

*Last updated: September 2025*
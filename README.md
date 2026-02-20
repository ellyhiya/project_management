# Corporate Project Management Studio (PM Studio)

A robust, enterprise-grade project management application built with **Laravel 12**, **Tailwind CSS**, and **Alpine.js**. Designed for professional corporate environments requiring strict accountability and data transparency.

## 🚀 Professional Features
- **Time Tracking & Burn Rate**: Track estimated vs. actual hours with real-time progress visualization.
- **Dependency Management**: Link projects to identify "Blockers," allowing managers to visualize bottlenecks.
- **Memory-Efficient Reporting**: CSV data streaming using `StreamedResponse` for high-performance exports.
- **RBAC (Role-Based Access Control)**: Granular permissions for Admins, Managers, and Contributors.
- **Hybrid Communication**: Public/Private comment toggles for client-facing transparency vs. internal technical discussion.

## 🛠 Technical Stack
- **Framework**: Laravel 12.x
- **Language**: PHP 8.2+
- **Frontend**: Blade, Tailwind CSS, Alpine.js, FullCalendar 6
- **Database**: MySQL with complex pivot relationships for task dependencies.

## 📈 Architecture Highlights
- **Clean Code**: Adheres to PSR-12 coding standards.
- **Security**: SQL Injection protection via Eloquent, CSRF protection, and custom RBAC middleware.
- **Scalability**: Database chunking implemented for large-scale data exports.
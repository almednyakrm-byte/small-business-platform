# منصة إدارة الأعمال کوچک (المبيعات، المحركات، الإيرادات، المشاريع)
==========================

## Overview & Project Purpose
---------------------------

منصة إدارة الأعمال کوچک هي تطبيق إلكتروني مصمم لتعزيز إدارة الأعمال الصغيرة من خلال إدارة المبيعات، المحركات، الإيرادات، والمشاريع. تهدف المنصة إلى تسهيل عمليات إدارة الأعمال وتحسين كفاءة الإنتاج.

### Project Purpose

- إدارة المبيعات: تتيح للمشرفين على المبيعات إدارة المبيعات بشكل فعال من خلال إدارة الطلبات، والإصدارات، والمرتجعات.
- إدارة المحركات: تتيح للمشرفين على المحركات إدارة المحركات بشكل فعال من خلال إدارة الإنتاج، والمرتجعات، والتعديلات.
- إدارة الإيرادات: تتيح للمشرفين على الإيرادات إدارة الإيرادات بشكل فعال من خلال إدارة الإيرادات، والمرتجعات، والتعديلات.
- إدارة المشاريع: تتيح للمشرفين على المشاريع إدارة المشاريع بشكل فعال من خلال إدارة المشاريع، والمرتجعات، والتعديلات.

## Project Structure Mapping
---------------------------

### Directory Structure

bash
project/
config/
database/
docker-compose.yml
docker-compose.override.yml
modules/
__init__.py
admin/
__init__.py
models.py
views.py
controllers.py
...
sales/
__init__.py
models.py
views.py
controllers.py
...
...
requirements.txt
run.py


### Module Structure

- `admin`: يحتوي على الموديلات، والفيو، والكونترولرز للوحة التحكم.
- `sales`: يحتوي على الموديلات، والفيو، والكونترولرز لإدارة المبيعات.
- `motors`: يحتوي على الموديلات، والفيو، والكونترولرز لإدارة المحركات.
- `revenue`: يحتوي على الموديلات، والفيو، والكونترولرز لإدارة الإيرادات.
- `projects`: يحتوي على الموديلات، والفيو، والكونترولرز لإدارة المشاريع.

## Step-by-Step Instructions on Running the Environment
---------------------------------------------------

### Install Dependencies

bash
pip install -r requirements.txt


### Build Docker Images

bash
docker-compose build


### Run Docker Containers

bash
docker-compose up


### Access the Application

- افتح متصفح الإنترنت واكتب `http://localhost:5000` لوصول إلى الواجهة الأمامية.
- افتح متصفح الإنترنت واكتب `http://localhost:5001` لوصول إلى الواجهة الخلفية.

## Listing of Modules, Tables, and Roles
--------------------------------------

### Modules

- `admin`: لوحة التحكم.
- `sales`: إدارة المبيعات.
- `motors`: إدارة المحركات.
- `revenue`: إدارة الإيرادات.
- `projects`: إدارة المشاريع.

### Tables

- `users`: إدارة المستخدمين.
- `sales_orders`: إدارة الطلبات.
- `sales_issues`: إدارة الإصدارات.
- `sales_returns`: إدارة المرتجعات.
- `motors_productions`: إدارة الإنتاج.
- `motors_issues`: إدارة الإصدارات.
- `motors_returns`: إدارة المرتجعات.
- `revenue_invoices`: إدارة الفواتير.
- `revenue_payments`: إدارة الدفع.
- `projects_tasks`: إدارة المهام.
- `projects_issues`: إدارة الإصدارات.
- `projects_returns`: إدارة المرتجعات.

### Roles

- `admin`: يمتلك جميع الصلاحيات.
- `sales_manager`: يمتلك صلاحيات إدارة المبيعات.
- `motor_manager`: يمتلك صلاحيات إدارة المحركات.
- `revenue_manager`: يمتلك صلاحيات إدارة الإيرادات.
- `project_manager`: يمتلك صلاحيات إدارة المشاريع.

## Contact Developer Details
---------------------------

- **Developer Name:** [اسم المطور]
- **Developer Email:** [بريد المطور]
- **Developer Phone:** [هاتف المطور]
- **Developer GitHub:** [لينك جيت هاب المطور]

---

## 📧 للتواصل (Contact)
almednyakrm@gmail.com
